//==== promiere code jenkis pepline ====

pipeline {
    agent any
    stages {
        stage('Test') {
            steps {
                echo 'Jenkinsfile detecte avec succes !'
            }
        }

        stage('SonarCloud Analysis') {
            steps {
                withSonarQubeEnv('SonarCloud') {
                    script {
                        def scannerHome = tool 'SonarScanner'
                        bat "\"${scannerHome}\\bin\\sonar-scanner.bat\" -Dsonar.organization=anouarelghannami -Dsonar.projectKey=anouarelghannami_projetphpp -Dsonar.sources=. -Dsonar.host.url=https://sonarcloud.io"
                    }
                }
            }
        }
        
        stage('Publish to Nexus') {
            steps {
                echo 'Upload to Nexus...'
                withCredentials([usernamePassword(credentialsId: 'nexus-credentials', usernameVariable: 'NEXUS_USER', passwordVariable: 'NEXUS_PASS')]) {
                    bat 'powershell Compress-Archive -Path ./* -DestinationPath projet.zip -Force'
                    bat 'curl -u %NEXUS_USER%:%NEXUS_PASS% --upload-file projet.zip http://localhost:8081/repository/projet-php/projet-v%BUILD_NUMBER%.zip'
                }
            }
        }

        stage('Deploy to XAMPP') {
            steps {
                echo 'Deploiement vers XAMPP...'
                bat 'powershell -Command "if (Test-Path C:\\xampp\\htdocs\\projet) { Remove-Item C:\\xampp\\htdocs\\projet -Recurse -Force }; Expand-Archive -Path projet.zip -DestinationPath C:\\xampp\\htdocs\\projet -Force"'
            }
        }
    }
}
// ===================================

// pipeline {
//     agent any
//     stages {
//         stage('Test') {
//             steps {
//                 echo 'Test en cours...'
//                 // إلا كان شي غلطة في PHP، هنا غادي يحبس و ما يكملش
//                 bat 'for /r %%f in (*.php) do php -l "%%f"'
//             }
//         }

//         stage('SonarCloud Analysis') {
//             steps {
//                 withSonarQubeEnv('SonarCloud') {
//                     script {
//                         def scannerHome = tool 'SonarScanner'
//                         bat "\"${scannerHome}\\bin\\sonar-scanner.bat\" -Dsonar.organization=anouarelghannami -Dsonar.projectKey=anouarelghannami_projetphpp -Dsonar.sources=. -Dsonar.host.url=https://sonarcloud.io -Dsonar.scanner.skipJreProvisioning=true"
//                     }
//                 }
//             }
//         }
        
//         stage('Publish to Nexus') {
//             steps {
//                 echo 'Upload to Nexus...'
//                 withCredentials([usernamePassword(credentialsId: 'nexus-credentials', usernameVariable: 'NEXUS_USER', passwordVariable: 'NEXUS_PASS')]) {
//                     bat 'powershell Compress-Archive -Path ./* -DestinationPath projet.zip -Force'
//                     bat 'curl -u %NEXUS_USER%:%NEXUS_PASS% --upload-file projet.zip http://localhost:8081/repository/projet-php/projet-v%BUILD_NUMBER%.zip'
//                 }
//             }
//         }

//         stage('Deploy') {
//             steps {
//                 echo 'Deploiement vers localhost...'
//                 bat 'powershell -Command "Expand-Archive -Path projet.zip -DestinationPath C:\\xampp\\htdocs\\projet -Force"'
//             }
//         }
//     }
// }
