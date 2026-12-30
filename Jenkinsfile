// Jenkins lance ces étapes et s'arrête à la première erreur
pipeline {
    agent any

    stages {
        stage('Installer') {
            steps {
                bat 'composer install --no-interaction --no-progress'
            }
        }

        // php -l : cherche les erreurs d'écriture dans chaque fichier
        stage('Vérifier le PHP') {
            steps {
                bat 'for /r app %%f in (*.php) do php -l "%%f" || exit /b 1'
                bat 'for /r routes %%f in (*.php) do php -l "%%f" || exit /b 1'
            }
        }

        // Laravel doit démarrer, trouver les routes et lire les vues
        stage('Vérifier Laravel') {
            steps {
                bat 'copy /y .env.example .env'
                bat 'php artisan key:generate'
                bat 'php artisan route:list'
                bat 'php artisan view:cache'
            }
        }
    }
}
