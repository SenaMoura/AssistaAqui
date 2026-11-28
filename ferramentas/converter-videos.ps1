# Gera copias MP4 (H.264 + AAC/MP3, faixa em portugues) que o navegador toca, sem mexer nos originais.
# Arquivo que ja toca como esta nao e copiado: entra no manifesto apontando para o original.
# Uso: .\converter-videos.ps1 -Origem F:\Movies -Destino C:\AssistaAqui-videos\filmes
# Pode ser interrompido e rodado de novo: o que ja foi convertido e pulado.
param(
    [Parameter(Mandatory)] [string]$Origem,
    [Parameter(Mandatory)] [string]$Destino,
    [int]$EspacoMinimoGB = 20,
    # Asgard (CDZ) vem em 1080p; em 720p cabe no disco e anime quase nao perde
    [int]$AlturaMaxima = 1080
)

$ErrorActionPreference = 'Stop'
$extensoesDeVideo = '.mp4', '.mkv', '.avi'
# propagandas de 30-80 s que vieram junto com alguns filmes
$padraoPropaganda = '^(COMANDOTORRENTS\.COM|BLUDV(\.TV)?)\.mp4$'
# acima disso (ex.: Vingadores 1080p com 12 GB) vale recodificar para caber no disco
$bitrateMaximo = 8000000
$toleranciaDuracaoSeg = 2
$manifesto = Join-Path $Destino '_manifesto.csv'
$log = Join-Path $Destino '_conversao.log'

function Write-Log([string]$mensagem) {
    $linha = '{0:yyyy-MM-dd HH:mm:ss}  {1}' -f (Get-Date), $mensagem
    Add-Content -LiteralPath $log -Value $linha -Encoding UTF8
    Write-Output $linha
}

function Get-InfoDoVideo([string]$caminho) {
    $json = & ffprobe -v error -show_streams -show_format -of json $caminho
    if ($LASTEXITCODE -ne 0) { throw "ffprobe nao conseguiu ler o arquivo" }
    return ($json -join "`n") | ConvertFrom-Json
}

function Get-FaixaDeAudio($info) {
    $audios = @($info.streams | Where-Object { $_.codec_type -eq 'audio' })
    if ($audios.Count -eq 0) { throw "arquivo sem audio" }
    $portugues = $audios | Where-Object { $_.tags.language -eq 'por' } | Select-Object -First 1
    $escolhida = if ($portugues) { $portugues } else { $audios[0] }
    return [pscustomobject]@{ Ordem = [array]::IndexOf($audios, $escolhida); Codec = $escolhida.codec_name }
}

function Test-VideoCompativel($video) {
    return $video.codec_name -eq 'h264' -and $video.pix_fmt -eq 'yuv420p' -and $video.height -le $AlturaMaxima
}

function Test-PesadoDemais($info) {
    return [double]$info.format.bit_rate -gt $bitrateMaximo
}

function Get-FiltroDeVideo($video) {
    $reduzir = "scale=-2:'min($AlturaMaxima,ih)'"
    if ($video.color_transfer -ne 'smpte2084') { return "$reduzir,format=yuv420p" }
    # HDR: sem tone mapping a imagem fica lavada em tela comum
    return "$reduzir,zscale=t=linear:npl=100,format=gbrpf32le,zscale=p=bt709," +
        "tonemap=hable:desat=0,zscale=t=bt709:m=bt709:r=tv,format=yuv420p"
}

function Get-PlanoDeConversao($info, [string]$extensao) {
    $video = $info.streams | Where-Object { $_.codec_type -eq 'video' } | Select-Object -First 1
    $audio = Get-FaixaDeAudio $info
    $copiaVideo = (Test-VideoCompativel $video) -and -not (Test-PesadoDemais $info)
    $copiaAudio = $audio.Codec -in 'aac', 'mp3'
    return [pscustomobject]@{
        TocaComoEsta = $extensao -eq '.mp4' -and $copiaVideo -and $copiaAudio -and $audio.Ordem -eq 0
        ArgsVideo    = if ($copiaVideo) { @('-c:v', 'copy') } else {
            # h264_nvenc exige driver NVIDIA com API 13.1; o instalado (13.0) recusa, entao vai pela CPU
            @('-vf', (Get-FiltroDeVideo $video), '-c:v', 'libx264', '-preset', 'veryfast',
              '-crf', '21', '-maxrate', '6M', '-bufsize', '12M') }
        ArgsAudio    = if ($copiaAudio) { @('-c:a', 'copy') } else { @('-c:a', 'aac', '-b:a', '192k', '-ac', '2') }
        OrdemAudio   = $audio.Ordem
    }
}

function Invoke-Ffmpeg([string]$entrada, [string]$saida, $plano) {
    $argumentos = @('-y', '-v', 'error', '-nostats', '-fflags', '+genpts', '-i', $entrada,
        '-map', '0:v:0', '-map', "0:a:$($plano.OrdemAudio)", '-sn', '-dn', '-map_metadata', '-1') +
        $plano.ArgsVideo + $plano.ArgsAudio + @('-movflags', '+faststart', '-f', 'mp4', $saida)
    # avisos do ffmpeg no stderr (ex.: "missing picture in access unit" em AVI antigo) nao sao falha:
    # quem decide e o codigo de saida e, depois, a conferencia da duracao
    $ErrorActionPreference = 'Continue'
    $erros = & ffmpeg @argumentos 2>&1
    if ($LASTEXITCODE -ne 0) { throw "ffmpeg falhou: $($erros | Select-Object -Last 3)" }
}

function Get-DuracaoSeg([string]$caminho) {
    return [double]::Parse((& ffprobe -v error -show_entries format=duration -of csv=p=0 $caminho),
        [Globalization.CultureInfo]::InvariantCulture)
}

function Convert-ParaMp4([string]$entrada, [string]$saida, $plano, [double]$duracao) {
    $temporario = "$saida.parcial"
    New-Item -ItemType Directory -Force -Path (Split-Path $saida) | Out-Null
    Invoke-Ffmpeg $entrada $temporario $plano
    $diferenca = [math]::Abs((Get-DuracaoSeg $temporario) - $duracao)
    if ($diferenca -gt $toleranciaDuracaoSeg) {
        Remove-Item -LiteralPath $temporario
        throw "duracao nao bate com o original (diferenca de $([int]$diferenca) s)"
    }
    Move-Item -LiteralPath $temporario -Destination $saida
}

function Add-AoManifesto([string]$origemArquivo, [string]$videoServido, [double]$duracao, [string]$modo) {
    [pscustomobject]@{ origem = $origemArquivo; video = $videoServido; duracao_seg = [int]$duracao; modo = $modo } |
        Export-Csv -LiteralPath $manifesto -Append -NoTypeInformation -Encoding UTF8
}

function Get-JaProcessados {
    if (-not (Test-Path -LiteralPath $manifesto)) { return @() }
    return @(Import-Csv -LiteralPath $manifesto | ForEach-Object { $_.origem })
}

function Assert-EspacoLivre {
    $livreGB = (Get-PSDrive (Split-Path $Destino -Qualifier).TrimEnd(':')).Free / 1GB
    if ($livreGB -lt $EspacoMinimoGB) { throw ("parei: so {0:N0} GB livres em {1}" -f $livreGB, $Destino) }
}

function Convert-Arquivo([IO.FileInfo]$arquivo) {
    $info = Get-InfoDoVideo $arquivo.FullName
    $plano = Get-PlanoDeConversao $info $arquivo.Extension.ToLower()
    $duracao = [double]::Parse($info.format.duration, [Globalization.CultureInfo]::InvariantCulture)
    if ($plano.TocaComoEsta) {
        Add-AoManifesto $arquivo.FullName $arquivo.FullName $duracao 'original'
        return 'original (toca como esta)'
    }
    Assert-EspacoLivre
    $relativo = $arquivo.FullName.Substring($Origem.TrimEnd('\').Length + 1)
    $saida = Join-Path $Destino ([IO.Path]::ChangeExtension($relativo, '.mp4'))
    Convert-ParaMp4 $arquivo.FullName $saida $plano $duracao
    $modo = if ($plano.ArgsVideo[1] -eq 'copy') { 'remux' } else { 'recodificado' }
    Add-AoManifesto $arquivo.FullName $saida $duracao $modo
    return $modo
}

New-Item -ItemType Directory -Force -Path $Destino | Out-Null
$jaProcessados = Get-JaProcessados
$arquivos = Get-ChildItem -LiteralPath $Origem -Recurse -File |
    Where-Object { $extensoesDeVideo -contains $_.Extension.ToLower() -and $_.Name -notmatch $padraoPropaganda } |
    Where-Object { $jaProcessados -notcontains $_.FullName } |
    Sort-Object FullName
Write-Log "inicio: $($arquivos.Count) arquivos de $Origem"
foreach ($arquivo in $arquivos) {
    try {
        Write-Log ("ok  {0}  -> {1}" -f $arquivo.Name, (Convert-Arquivo $arquivo))
    } catch [System.Management.Automation.RuntimeException] {
        Write-Log "ERRO  $($arquivo.Name): $($_.Exception.Message)"
        if ($_.Exception.Message -like 'parei:*') { break }
    }
}
Write-Log 'fim'
