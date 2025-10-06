<?php

/**
 * Script de test des permissions de fichiers
 * Vérifie que les permissions de fichiers sont correctement configurées
 */

class PermissionsTest
{
    private $testResults = [];

    public function testFilePermissions()
    {
        echo "=== TEST DES PERMISSIONS DE FICHIERS ===\n";

        $fileTests = [
            [
                'path' => 'var/cache/',
                'description' => 'Répertoire de cache',
                'expectedPermissions' => '755',
                'critical' => true
            ],
            [
                'path' => 'var/log/',
                'description' => 'Répertoire de logs',
                'expectedPermissions' => '755',
                'critical' => true
            ],
            [
                'path' => 'var/sessions/',
                'description' => 'Répertoire de sessions',
                'expectedPermissions' => '755',
                'critical' => true
            ],
            [
                'path' => 'public/uploads/',
                'description' => 'Répertoire d\'upload',
                'expectedPermissions' => '755',
                'critical' => true
            ],
            [
                'path' => 'config/',
                'description' => 'Répertoire de configuration',
                'expectedPermissions' => '755',
                'critical' => true
            ],
            [
                'path' => 'src/',
                'description' => 'Code source',
                'expectedPermissions' => '755',
                'critical' => true
            ],
            [
                'path' => 'templates/',
                'description' => 'Templates Twig',
                'expectedPermissions' => '755',
                'critical' => true
            ],
            [
                'path' => 'public/',
                'description' => 'Répertoire public',
                'expectedPermissions' => '755',
                'critical' => true
            ]
        ];

        foreach ($fileTests as $test) {
            echo "\n--- {$test['description']} ({$test['path']}) ---\n";
            
            if (file_exists($test['path'])) {
                $permissions = $this->getFilePermissions($test['path']);
                $expected = $test['expectedPermissions'];
                
                if ($permissions === $expected) {
                    echo "✅ Permissions correctes: $permissions\n";
                } else {
                    echo "❌ Permissions incorrectes: $permissions (attendu: $expected)\n";
                    
                    if ($test['critical']) {
                        echo "⚠️  CRITIQUE: Permissions incorrectes sur un fichier critique\n";
                    }
                }
            } else {
                echo "⚠️  Fichier/répertoire non trouvé\n";
            }
        }
    }

    public function testSensitiveFilePermissions()
    {
        echo "\n=== TEST DES PERMISSIONS DE FICHIERS SENSIBLES ===\n";

        $sensitiveFiles = [
            [
                'path' => '.env',
                'description' => 'Fichier d\'environnement',
                'expectedPermissions' => '600',
                'critical' => true
            ],
            [
                'path' => '.env.local',
                'description' => 'Fichier d\'environnement local',
                'expectedPermissions' => '600',
                'critical' => true
            ],
            [
                'path' => 'config/packages/security.yaml',
                'description' => 'Configuration de sécurité',
                'expectedPermissions' => '644',
                'critical' => true
            ],
            [
                'path' => 'config/packages/doctrine.yaml',
                'description' => 'Configuration Doctrine',
                'expectedPermissions' => '644',
                'critical' => true
            ],
            [
                'path' => 'composer.json',
                'description' => 'Configuration Composer',
                'expectedPermissions' => '644',
                'critical' => false
            ],
            [
                'path' => 'composer.lock',
                'description' => 'Lock Composer',
                'expectedPermissions' => '644',
                'critical' => false
            ],
            [
                'path' => 'package.json',
                'description' => 'Configuration NPM',
                'expectedPermissions' => '644',
                'critical' => false
            ],
            [
                'path' => 'package-lock.json',
                'description' => 'Lock NPM',
                'expectedPermissions' => '644',
                'critical' => false
            ]
        ];

        foreach ($sensitiveFiles as $file) {
            echo "\n--- {$file['description']} ({$file['path']}) ---\n";
            
            if (file_exists($file['path'])) {
                $permissions = $this->getFilePermissions($file['path']);
                $expected = $file['expectedPermissions'];
                
                if ($permissions === $expected) {
                    echo "✅ Permissions correctes: $permissions\n";
                } else {
                    echo "❌ Permissions incorrectes: $permissions (attendu: $expected)\n";
                    
                    if ($file['critical']) {
                        echo "⚠️  CRITIQUE: Permissions incorrectes sur un fichier sensible\n";
                    }
                }
            } else {
                echo "⚠️  Fichier non trouvé\n";
            }
        }
    }

    public function testDirectoryPermissions()
    {
        echo "\n=== TEST DES PERMISSIONS DE RÉPERTOIRES ===\n";

        $directoryTests = [
            [
                'path' => 'var/',
                'description' => 'Répertoire var',
                'expectedPermissions' => '755',
                'critical' => true
            ],
            [
                'path' => 'var/cache/',
                'description' => 'Cache',
                'expectedPermissions' => '755',
                'critical' => true
            ],
            [
                'path' => 'var/log/',
                'description' => 'Logs',
                'expectedPermissions' => '755',
                'critical' => true
            ],
            [
                'path' => 'var/sessions/',
                'description' => 'Sessions',
                'expectedPermissions' => '755',
                'critical' => true
            ],
            [
                'path' => 'public/',
                'description' => 'Répertoire public',
                'expectedPermissions' => '755',
                'critical' => true
            ],
            [
                'path' => 'public/uploads/',
                'description' => 'Uploads',
                'expectedPermissions' => '755',
                'critical' => true
            ],
            [
                'path' => 'config/',
                'description' => 'Configuration',
                'expectedPermissions' => '755',
                'critical' => true
            ],
            [
                'path' => 'src/',
                'description' => 'Code source',
                'expectedPermissions' => '755',
                'critical' => true
            ],
            [
                'path' => 'templates/',
                'description' => 'Templates',
                'expectedPermissions' => '755',
                'critical' => true
            ]
        ];

        foreach ($directoryTests as $test) {
            echo "\n--- {$test['description']} ({$test['path']}) ---\n";
            
            if (is_dir($test['path'])) {
                $permissions = $this->getFilePermissions($test['path']);
                $expected = $test['expectedPermissions'];
                
                if ($permissions === $expected) {
                    echo "✅ Permissions correctes: $permissions\n";
                } else {
                    echo "❌ Permissions incorrectes: $permissions (attendu: $expected)\n";
                    
                    if ($test['critical']) {
                        echo "⚠️  CRITIQUE: Permissions incorrectes sur un répertoire critique\n";
                    }
                }
            } else {
                echo "⚠️  Répertoire non trouvé\n";
            }
        }
    }

    public function testFileOwnership()
    {
        echo "\n=== TEST DE LA PROPRIÉTÉ DES FICHIERS ===\n";

        $ownershipTests = [
            [
                'path' => 'var/',
                'description' => 'Répertoire var',
                'critical' => true
            ],
            [
                'path' => 'var/cache/',
                'description' => 'Cache',
                'critical' => true
            ],
            [
                'path' => 'var/log/',
                'description' => 'Logs',
                'critical' => true
            ],
            [
                'path' => 'var/sessions/',
                'description' => 'Sessions',
                'critical' => true
            ],
            [
                'path' => 'public/uploads/',
                'description' => 'Uploads',
                'critical' => true
            ],
            [
                'path' => '.env',
                'description' => 'Fichier d\'environnement',
                'critical' => true
            ],
            [
                'path' => 'config/',
                'description' => 'Configuration',
                'critical' => true
            ],
            [
                'path' => 'src/',
                'description' => 'Code source',
                'critical' => true
            ]
        ];

        foreach ($ownershipTests as $test) {
            echo "\n--- {$test['description']} ({$test['path']}) ---\n";
            
            if (file_exists($test['path'])) {
                $ownership = $this->getFileOwnership($test['path']);
                
                if ($ownership) {
                    echo "✅ Propriétaire: $ownership\n";
                } else {
                    echo "❌ Impossible de déterminer le propriétaire\n";
                    
                    if ($test['critical']) {
                        echo "⚠️  CRITIQUE: Impossible de déterminer le propriétaire d'un fichier critique\n";
                    }
                }
            } else {
                echo "⚠️  Fichier/répertoire non trouvé\n";
            }
        }
    }

    public function testWorldWritableFiles()
    {
        echo "\n=== TEST DES FICHIERS ÉCRITABLES PAR TOUS ===\n";

        $worldWritableFiles = $this->findWorldWritableFiles('.');
        
        if (empty($worldWritableFiles)) {
            echo "✅ Aucun fichier n'est accessible en écriture par tous\n";
        } else {
            echo "❌ Fichiers accessibles en écriture par tous:\n";
            
            foreach ($worldWritableFiles as $file) {
                $permissions = $this->getFilePermissions($file);
                echo "  - $file (permissions: $permissions)\n";
            }
        }
    }

    public function testExecutableFiles()
    {
        echo "\n=== TEST DES FICHIERS EXÉCUTABLES ===\n";

        $executableFiles = $this->findExecutableFiles('.');
        
        if (empty($executableFiles)) {
            echo "✅ Aucun fichier exécutable trouvé\n";
        } else {
            echo "⚠️  Fichiers exécutables trouvés:\n";
            
            foreach ($executableFiles as $file) {
                $permissions = $this->getFilePermissions($file);
                echo "  - $file (permissions: $permissions)\n";
            }
        }
    }

    public function testSymlinks()
    {
        echo "\n=== TEST DES LIENS SYMBOLIQUES ===\n";

        $symlinks = $this->findSymlinks('.');
        
        if (empty($symlinks)) {
            echo "✅ Aucun lien symbolique trouvé\n";
        } else {
            echo "⚠️  Liens symboliques trouvés:\n";
            
            foreach ($symlinks as $symlink) {
                $target = readlink($symlink);
                echo "  - $symlink -> $target\n";
            }
        }
    }

    private function getFilePermissions($path)
    {
        if (!file_exists($path)) {
            return null;
        }

        $perms = fileperms($path);
        $octal = substr(sprintf('%o', $perms), -3);
        
        return $octal;
    }

    private function getFileOwnership($path)
    {
        if (!file_exists($path)) {
            return null;
        }

        $owner = posix_getpwuid(fileowner($path));
        $group = posix_getgrgid(filegroup($path));
        
        if ($owner && $group) {
            return $owner['name'] . ':' . $group['name'];
        }
        
        return null;
    }

    private function findWorldWritableFiles($directory)
    {
        $worldWritableFiles = [];
        
        if (!is_dir($directory)) {
            return $worldWritableFiles;
        }
        
        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($directory, RecursiveDirectoryIterator::SKIP_DOTS)
        );
        
        foreach ($iterator as $file) {
            if ($file->isFile()) {
                $perms = $file->getPerms();
                
                // Vérifier si le fichier est accessible en écriture par tous (world writable)
                if ($perms & 0x0002) {
                    $worldWritableFiles[] = $file->getPathname();
                }
            }
        }
        
        return $worldWritableFiles;
    }

    private function findExecutableFiles($directory)
    {
        $executableFiles = [];
        
        if (!is_dir($directory)) {
            return $executableFiles;
        }
        
        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($directory, RecursiveDirectoryIterator::SKIP_DOTS)
        );
        
        foreach ($iterator as $file) {
            if ($file->isFile()) {
                $perms = $file->getPerms();
                
                // Vérifier si le fichier est exécutable
                if ($perms & 0x0040 || $perms & 0x0008 || $perms & 0x0001) {
                    $executableFiles[] = $file->getPathname();
                }
            }
        }
        
        return $executableFiles;
    }

    private function findSymlinks($directory)
    {
        $symlinks = [];
        
        if (!is_dir($directory)) {
            return $symlinks;
        }
        
        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($directory, RecursiveDirectoryIterator::SKIP_DOTS)
        );
        
        foreach ($iterator as $file) {
            if ($file->isLink()) {
                $symlinks[] = $file->getPathname();
            }
        }
        
        return $symlinks;
    }

    public function runAllTests()
    {
        echo "🔒 DÉBUT DES TESTS DE PERMISSIONS\n";
        echo "=================================\n";

        $this->testFilePermissions();
        $this->testSensitiveFilePermissions();
        $this->testDirectoryPermissions();
        $this->testFileOwnership();
        $this->testWorldWritableFiles();
        $this->testExecutableFiles();
        $this->testSymlinks();

        echo "\n✅ TESTS TERMINÉS\n";
        echo "\n📋 RÉSUMÉ:\n";
        echo "- Vérifiez les permissions des fichiers critiques\n";
        echo "- Limitez l'accès aux fichiers sensibles\n";
        echo "- Évitez les fichiers accessibles en écriture par tous\n";
        echo "- Contrôlez les fichiers exécutables\n";
        echo "- Surveillez les liens symboliques\n";
        echo "- Configurez correctement la propriété des fichiers\n";
    }
}

// Exécution des tests
$test = new PermissionsTest();
$test->runAllTests();