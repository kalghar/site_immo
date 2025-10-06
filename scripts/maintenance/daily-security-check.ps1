# Script de vérification de sécurité quotidienne
# À exécuter chaque jour pour surveiller la sécurité

Write-Host "🔒 VÉRIFICATION DE SÉCURITÉ QUOTIDIENNE" -ForegroundColor Green
Write-Host "=====================================" -ForegroundColor Green

# Date et heure
$timestamp = Get-Date -Format "yyyy-MM-dd HH:mm:ss"
Write-Host "📅 Date: $timestamp" -ForegroundColor Cyan

# Vérification des permissions des fichiers sensibles
Write-Host "`n📁 VÉRIFICATION DES PERMISSIONS" -ForegroundColor Yellow
Write-Host "-------------------------------" -ForegroundColor Yellow

$sensitiveFiles = @(
    ".env",
    ".env.local",
    "config/packages/security.yaml",
    "var/log/dev.log"
)

foreach ($file in $sensitiveFiles) {
    if (Test-Path $file) {
        $acl = Get-Acl $file
        $isSecure = $true
        
        foreach ($access in $acl.Access) {
            if ($access.IdentityReference -like "*Utilisateurs*" -and $access.FileSystemRights -like "*Write*") {
                $isSecure = $false
                break
            }
        }
        
        if ($isSecure) {
            Write-Host "✅ $file : Permissions sécurisées" -ForegroundColor Green
        } else {
            Write-Host "❌ $file : Permissions non sécurisées" -ForegroundColor Red
        }
    } else {
        Write-Host "⚠️  $file : Fichier non trouvé" -ForegroundColor Yellow
    }
}

# Vérification de la taille des logs
Write-Host "`n📊 VÉRIFICATION DES LOGS" -ForegroundColor Yellow
Write-Host "------------------------" -ForegroundColor Yellow

$logFiles = @(
    "var/log/dev.log",
    "var/log/prod.log",
    "var/log/error.log"
)

foreach ($logFile in $logFiles) {
    if (Test-Path $logFile) {
        $size = (Get-Item $logFile).Length / 1MB
        $sizeFormatted = [math]::Round($size, 2)
        
        if ($size -lt 100) {
            Write-Host "✅ $logFile : $sizeFormatted MB (OK)" -ForegroundColor Green
        } elseif ($size -lt 500) {
            Write-Host "⚠️  $logFile : $sizeFormatted MB (Attention)" -ForegroundColor Yellow
        } else {
            Write-Host "❌ $logFile : $sizeFormatted MB (Trop volumineux)" -ForegroundColor Red
        }
    }
}

# Vérification des erreurs récentes
Write-Host "`n🔍 ANALYSE DES ERREURS RÉCENTES" -ForegroundColor Yellow
Write-Host "-------------------------------" -ForegroundColor Yellow

if (Test-Path "var/log/dev.log") {
    $recentErrors = Get-Content "var/log/dev.log" | Where-Object { $_ -match "ERROR|CRITICAL" } | Select-Object -Last 10
    
    if ($recentErrors.Count -eq 0) {
        Write-Host "✅ Aucune erreur récente détectée" -ForegroundColor Green
    } else {
        Write-Host "⚠️  $($recentErrors.Count) erreurs récentes détectées" -ForegroundColor Yellow
        
        # Analyser les types d'erreurs
        $errorTypes = @{}
        foreach ($error in $recentErrors) {
            if ($error -match "SQLSTATE") {
                $errorTypes["Erreurs SQL"]++
            } elseif ($error -match "NotFoundHttpException") {
                $errorTypes["Routes non trouvées"]++
            } elseif ($error -match "AccessDeniedException") {
                $errorTypes["Accès refusé"]++
            } else {
                $errorTypes["Autres erreurs"]++
            }
        }
        
        foreach ($type in $errorTypes.Keys) {
            Write-Host "  - $type : $($errorTypes[$type])" -ForegroundColor Yellow
        }
    }
}

# Vérification de l'espace disque
Write-Host "`n💾 VÉRIFICATION DE L'ESPACE DISQUE" -ForegroundColor Yellow
Write-Host "----------------------------------" -ForegroundColor Yellow

$drive = Get-WmiObject -Class Win32_LogicalDisk -Filter "DeviceID='C:'"
$freeSpaceGB = [math]::Round($drive.FreeSpace / 1GB, 2)
$totalSpaceGB = [math]::Round($drive.Size / 1GB, 2)
$usedPercent = [math]::Round((($drive.Size - $drive.FreeSpace) / $drive.Size) * 100, 1)

Write-Host "💽 Espace libre : $freeSpaceGB GB / $totalSpaceGB GB ($usedPercent% utilisé)" -ForegroundColor Cyan

if ($usedPercent -lt 80) {
    Write-Host "✅ Espace disque suffisant" -ForegroundColor Green
} elseif ($usedPercent -lt 90) {
    Write-Host "⚠️  Espace disque limité" -ForegroundColor Yellow
} else {
    Write-Host "❌ Espace disque critique" -ForegroundColor Red
}

# Recommandations
Write-Host "`n📋 RECOMMANDATIONS" -ForegroundColor Yellow
Write-Host "------------------" -ForegroundColor Yellow

Write-Host "1. Vérifiez les logs d'erreur régulièrement" -ForegroundColor White
Write-Host "2. Surveillez l'espace disque" -ForegroundColor White
Write-Host "3. Testez les sauvegardes" -ForegroundColor White
Write-Host "4. Mettez à jour les dépendances" -ForegroundColor White
Write-Host "5. Exécutez les tests de sécurité hebdomadaires" -ForegroundColor White

# Sauvegarde du rapport
$reportFile = "scripts/maintenance/security-report-$(Get-Date -Format 'yyyy-MM-dd').txt"
$reportContent = @"
RAPPORT DE SÉCURITÉ QUOTIDIENNE
Date: $timestamp

PERMISSIONS:
$(Get-Content $MyInvocation.MyCommand.Path | Select-String "✅|❌|⚠️")

LOGS:
$(Get-Content $MyInvocation.MyCommand.Path | Select-String "MB|erreurs")

ESPACE DISQUE:
$freeSpaceGB GB libre sur $totalSpaceGB GB ($usedPercent% utilisé)
"@

$reportContent | Out-File -FilePath $reportFile -Encoding UTF8
Write-Host "`n📄 Rapport sauvegardé : $reportFile" -ForegroundColor Cyan

Write-Host "`n✅ Vérification terminée" -ForegroundColor Green
