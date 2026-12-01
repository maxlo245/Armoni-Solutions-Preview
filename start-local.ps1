[CmdletBinding()]
param(
    [ValidateRange(1, 65535)]
    [int]$PhpPort = 8000,

    [ValidateRange(1, 65535)]
    [int]$PreviewPort = 3000,

    [switch]$NoOpen
)

$ErrorActionPreference = 'Stop'
$projectRoot = Split-Path -Parent $MyInvocation.MyCommand.Path
$php = Get-Command php -ErrorAction SilentlyContinue

if (-not $php) {
    $wingetPackages = Join-Path $env:LOCALAPPDATA 'Microsoft\WinGet\Packages'
    if (Test-Path -LiteralPath $wingetPackages) {
        $phpPackage = Get-ChildItem `
            -LiteralPath $wingetPackages `
            -Directory `
            -Filter 'PHP.PHP.*' `
            | Sort-Object Name -Descending `
            | Select-Object -First 1

        if ($phpPackage) {
            $phpExecutable = Join-Path $phpPackage.FullName 'php.exe'
            if (Test-Path -LiteralPath $phpExecutable) {
                $php = Get-Command $phpExecutable
            }
        }
    }
}

$npm = Get-Command npm.cmd -ErrorAction SilentlyContinue

if ($PhpPort -eq $PreviewPort) {
    throw "Le serveur PHP et l'aperçu doivent utiliser des ports différents."
}

if (-not $php) {
    throw @'
PHP 8 ou plus est nécessaire pour afficher ce site. Installez-le avec :
winget install --id PHP.PHP.8.3 --exact
Puis relancez PowerShell et ce script.
'@
}

if (-not $npm) {
    throw 'Node.js avec npm est nécessaire pour le rechargement automatique. Installez Node.js puis relancez ce script.'
}

$phpVersion = & $php.Source -r 'echo PHP_MAJOR_VERSION;'
if ($LASTEXITCODE -ne 0 -or [int]$phpVersion -lt 8) {
    throw 'Ce site nécessite PHP 8 ou plus. Mettez votre installation de PHP à jour.'
}

$phpServer = $null

try {
    $phpServer = Start-Process `
        -FilePath $php.Source `
        -ArgumentList @('-S', "127.0.0.1:$PhpPort", '-t', "`"$projectRoot`"") `
        -WorkingDirectory $projectRoot `
        -PassThru `
        -NoNewWindow

    $serverReady = $false
    for ($attempt = 0; $attempt -lt 40; $attempt++) {
        if ($phpServer.HasExited) {
            throw "Le serveur PHP s'est arrêté avant de démarrer. Vérifiez la sortie ci-dessus."
        }

        try {
            $response = Invoke-WebRequest `
                -Uri "http://127.0.0.1:$PhpPort/" `
                -Method Get `
                -UseBasicParsing `
                -TimeoutSec 2
            if ($response.StatusCode -eq 200) {
                $serverReady = $true
                break
            }
        } catch {
            Start-Sleep -Milliseconds 250
        }
    }

    if (-not $serverReady) {
        throw "Le serveur PHP n'a pas répondu sur le port $PhpPort. Vérifiez si ce port est déjà utilisé."
    }

    $browserSyncArguments = @(
        'exec',
        '--yes',
        '--package=browser-sync@3.0.4',
        '--',
        'browser-sync',
        'start',
        '--cwd',
        $projectRoot,
        '--proxy',
        "127.0.0.1:$PhpPort",
        '--listen',
        '127.0.0.1',
        '--port',
        "$PreviewPort",
        '--files',
        '*.php,*.txt,*.ico,*.webmanifest,Admins/**/*.php,Contact/**/*.php,Formulaire/**/*.php,Legales/**/*.php,config/**/*.php,includes/**/*.php,tools/**/*.php,cron/**/*.php,css/**/*.css,js/**/*.js,images/**/*',
        '--reload-delay',
        '300',
        '--no-ui',
        '--no-notify',
        '--no-online'
    )

    if ($NoOpen) {
        $browserSyncArguments += '--no-open'
    } else {
        $browserSyncArguments += @('--open', 'local')
    }

    Write-Host "`nLe site est servi par PHP sur le port $PhpPort."
    Write-Host "L'aperçu avec rechargement automatique sera disponible sur http://127.0.0.1:$PreviewPort"
    Write-Host 'Enregistrez un fichier pour actualiser automatiquement le navigateur.'
    Write-Host 'Appuyez sur Ctrl+C pour arrêter les deux serveurs.' "`n"

    & $npm.Source @browserSyncArguments
    if ($LASTEXITCODE -ne 0) {
        throw "BrowserSync s'est arrêté avec le code $LASTEXITCODE."
    }
} finally {
    if ($phpServer -and -not $phpServer.HasExited) {
        Stop-Process -Id $phpServer.Id
    }
}
