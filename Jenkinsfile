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
        stage('Deploy DVWA') {
            steps {
                echo 'DVWA deploy edilir...'
                sh '''
                    docker rm -f dvwa || true
                    docker run -d --name dvwa -p 8081:80 vulnerables/web-dvwa
                    sleep 30
                '''
            }
        }
        stage('DAST - OWASP ZAP') {
            steps {
                echo 'DAST (ZAP) skani baslayir...'
                sh '''
                    docker run --rm --network host ghcr.io/zaproxy/zaproxy:stable \
                        zap-baseline.py -t http://localhost:8081 -I || true
                '''
            }
        }
    }
}
