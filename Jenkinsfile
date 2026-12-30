pipeline {
    agent any
    stages {
        stage('Checkout') {
            steps {
                echo 'Kod cekilir...'
                checkout scm
            }
        }
        stage('SAST - Semgrep') {
            steps {
                echo 'SAST (Semgrep) skani baslayir...'
                sh '''
                    docker run --rm --volumes-from jenkins semgrep/semgrep \
                        semgrep scan \
                        --config "p/php" \
                        --config "p/security-audit" \
                        "$WORKSPACE" || true
                '''
            }
        }
        stage('SCA - Trivy') {
            steps {
                echo 'SCA (Trivy) skani baslayir...'
                sh '''
                    docker run --rm --volumes-from jenkins aquasec/trivy:latest \
                        fs --scanners vuln,secret,misconfig \
                        --severity HIGH,CRITICAL \
                        "$WORKSPACE" || true
                '''
            }
        }
    }
}
