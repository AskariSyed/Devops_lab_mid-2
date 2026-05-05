pipeline {
  agent any
  environment {
    IMAGE = "devops-mid-php:${env.BUILD_NUMBER}"
    CONTAINER = "devops-mid-${env.BUILD_NUMBER}"
  }

  stages {
    stage('Checkout') {
      steps { checkout scm }
    }

    stage('Build image') {
      steps {
        bat 'docker version'
        bat 'docker build -t %IMAGE% .'
      }
    }

    stage('Allocate port') {
      steps {
        script {
          env.HOST_PORT = powershell(returnStdout: true, script: '''
            $listener = [System.Net.Sockets.TcpListener]::new([System.Net.IPAddress]::Loopback, 0)
            $listener.Start()
            $port = $listener.LocalEndpoint.Port
            $listener.Stop()
            Write-Output $port
          ''').trim()
        }
      }
    }

    stage('Run container') {
      steps {
        bat 'docker run -d --rm -p %HOST_PORT%:80 --name %CONTAINER% %IMAGE%'
        powershell '\$i = 0; while (\$i -lt 15) { try { Invoke-WebRequest -UseBasicParsing http://localhost:$env:HOST_PORT/index.php -ErrorAction Stop | Out-Null; break } catch { Start-Sleep -Seconds 1; \$i++ } }'
      }
    }

    stage('Smoke test') {
      steps {
        powershell 'try { Invoke-WebRequest -UseBasicParsing http://localhost:$env:HOST_PORT/index.php -ErrorAction Stop | Out-Null } catch { docker logs $env:CONTAINER; throw }'
      }
    }

    stage('Cleanup') {
      steps {
        bat 'docker stop %CONTAINER% 2>nul || exit /b 0'
      }
    }
  }

  post {
    always {
      bat 'docker ps -a'
    }
    success {
      echo 'Build, run and smoke test succeeded.'
    }
    failure {
      echo 'Pipeline failed; check logs above.'
    }
  }
}