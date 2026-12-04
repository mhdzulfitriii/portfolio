<#
.SYNOPSIS
    Runs the Portfolio Image Compiler Service to ensure every raster image under asset/
    is compiled to at most 10 MB (configurable via -MaxMB) while preserving exact filenames,
    EXIF orientation, and color profiles.

.EXAMPLE
    powershell -ExecutionPolicy Bypass -File scripts/compile_images.ps1
    powershell -ExecutionPolicy Bypass -File scripts/compile_images.ps1 -MaxMB 10 -DryRun
#>

param(
    [string]$Target = 'asset',
    [double]$MaxMB = 10,
    [switch]$DryRun,
    [switch]$Force,
    [string]$BackupDir = ''
)

$ErrorActionPreference = 'Stop'

$repoRoot = (Resolve-Path (Join-Path $PSScriptRoot '..')).Path
$compilerScript = Join-Path $repoRoot 'services\image_compiler.py'

if (-not (Test-Path $compilerScript)) {
    throw "Image compiler service not found at: $compilerScript"
}

$pythonCmd = Get-Command python -ErrorAction SilentlyContinue
if (-not $pythonCmd) {
    $pythonCmd = Get-Command py -ErrorAction SilentlyContinue
}
if (-not $pythonCmd) {
    throw "Python 3 with Pillow is required to run the image compiler service."
}

$targetPath = if ([System.IO.Path]::IsPathRooted($Target)) { $Target } else { Join-Path $repoRoot $Target }

$pyArgs = @(
    $compilerScript,
    '--target', $targetPath,
    '--max-mb', $MaxMB.ToString([System.Globalization.CultureInfo]::InvariantCulture)
)

if ($DryRun) { $pyArgs += '--dry-run' }
if ($Force)  { $pyArgs += '--force' }
if ($BackupDir -ne '') {
    $resolvedBackup = if ([System.IO.Path]::IsPathRooted($BackupDir)) { $BackupDir } else { Join-Path $repoRoot $BackupDir }
    $pyArgs += @('--backup-dir', $resolvedBackup)
}

& $pythonCmd.Source @pyArgs
exit $LASTEXITCODE
