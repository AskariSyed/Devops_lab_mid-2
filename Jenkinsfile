pipeline {
  agent any
  environment {
    IMAGE = "devops-mid-php:${env.BUILD_NUMBER}"
    CONTAINER = "devops-mid-${env.BUILD_NUMBER}"
    PORT = "8000"
  }

  stages {
    stage('Checkout') {
      steps { checkout scm }
    }

    stage('Build image') {
      steps {
        sh 'docker version || true'
        sh 'docker build -t $IMAGE .'
      }
    }

    stage('Run container') {
      steps {
        sh '''
          docker run -d --rm -p ${PORT}:80 --name ${CONTAINER} ${IMAGE}
          sleep 2
          curl -fsS http://localhost:${PORT}/index.php
        '''
      }
    }

    stage('Smoke test') {
      steps {
        sh 'curl -fsS http://localhost:${PORT}/index.php || (docker logs ${CONTAINER} && exit 1)'
      }
    }

    stage('Cleanup') {
      steps {
        sh 'docker stop ${CONTAINER} || true'
      }
    }
  }

  post {
    always {
      sh 'docker ps -a || true'
    }
    success {
      echo 'Build, run and smoke test succeeded.'
    }
    failure {
      echo 'Pipeline failed; check logs above.'
    }
  }
}