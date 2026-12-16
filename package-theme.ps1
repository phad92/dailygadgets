<#
.SYNOPSIS
    Packages the DailyGadget WordPress theme into a clean dailygadget.zip archive.
#>
[CmdletBinding()]
param(
    [string]$OutputZip = ''
)

$ErrorActionPreference = 'Stop'

$sourceRoot = if ($PSScriptRoot) { $PSScriptRoot } else { (Get-Location).Path }
if ([string]::IsNullOrWhiteSpace($OutputZip)) {
    $OutputZip = Join-Path $sourceRoot 'dailygadget.zip'
}

$themeSlug     = 'dailygadget'
$excludedDirs  = @('.git', 'node_modules', '.vscode', '.idea', 'scratch', 'tmp', '.tmp', '.gemini', 'src')
$excludedFiles = @('package-theme.ps1', 'dailygadget.zip', 'package.json', 'package-lock.json', '.DS_Store', 'Thumbs.db')

if (Test-Path $OutputZip) {
    Remove-Item -Path $OutputZip -Force
}

Add-Type -AssemblyName System.IO.Compression
Add-Type -AssemblyName System.IO.Compression.FileSystem

$zip = [System.IO.Compression.ZipFile]::Open($OutputZip, [System.IO.Compression.ZipArchiveMode]::Create)
try {
    Get-ChildItem -Path $sourceRoot -Recurse -File -Force | ForEach-Object {
        $relativePath = $_.FullName.Substring($sourceRoot.Length).TrimStart('\', '/')
        if ([string]::IsNullOrWhiteSpace($relativePath)) {
            return
        }

        $segments = $relativePath -split '[\\/]'
        foreach ($dir in $excludedDirs) {
            if ($segments -contains $dir) {
                return
            }
        }

        if ($excludedFiles -contains $_.Name -or $_.Extension -eq '.log') {
            return
        }

        $entryName = ($themeSlug + '/' + $relativePath).Replace('\', '/')
        [System.IO.Compression.ZipFileExtensions]::CreateEntryFromFile(
            $zip,
            $_.FullName,
            $entryName,
            [System.IO.Compression.CompressionLevel]::Optimal
        ) | Out-Null
    }
}
finally {
    $zip.Dispose()
}

Write-Host "Created clean theme package: $OutputZip"
