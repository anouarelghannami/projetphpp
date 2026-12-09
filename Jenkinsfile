pipeline {
    agent any
    stages {
        stage('Test') {
            steps {
                echo 'Jenkinsfile detecte avec succes !'
            }
        }

        // stage('SonarCloud Analysis') {
        //     steps {
        //         withSonarQubeEnv('SonarCloud') {
        //             script {
        //                 def scannerHome = tool 'SonarScanner'
        //                 bat "\"${scannerHome}\\bin\\sonar-scanner.bat\" -Dsonar.organization=anouarelghannami -Dsonar.projectKey=anouarelghannami_projetphpp -Dsonar.sources=. -Dsonar.host.url=https://sonarcloud.io"
        //             }
        //         }
        //     }
        // }
        
        stage('Publish to Nexus') {
            steps {
                echo 'Upload to Nexus...'
                withCredentials([usernamePassword(credentialsId: 'nexus-credentials', usernameVariable: 'NEXUS_USER', passwordVariable: 'NEXUS_PASS')]) {
                    bat 'powershell Compress-Archive -Path ./* -DestinationPath projet.zip -Force'
                    bat 'curl -u %NEXUS_USER%:%NEXUS_PASS% --upload-file projet.zip http://localhost:8081/repository/projet-php/projet-v%BUILD_NUMBER%.zip'
                }
            }
        }
    }
}
