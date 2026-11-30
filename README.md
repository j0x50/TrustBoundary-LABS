# TrustBoundary-LABS

![OWASP](https://img.shields.io/badge/OWASP-000000?style=for-the-badge&logo=owasp&logoColor=white)
![Linux](https://img.shields.io/badge/Linux-FCC624?style=for-the-badge&logo=linux&logoColor=black)
![Docker](https://img.shields.io/badge/Docker-2496ED?style=for-the-badge&logo=docker&logoColor=white)
![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)
![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![PostgreSQL](https://img.shields.io/badge/PostgreSQL-336791?style=for-the-badge&logo=postgresql&logoColor=white)
![License](https://img.shields.io/badge/License-Educational-blue?style=for-the-badge)

---
![XSS Lab](img/xss-lab.png)

## Project Overview

This repository is built for **educational purposes**, aimed at:

- Demonstrating key web security vulnerabilities.
- Allowing users to safely experiment with attack and defense mechanisms.
- Providing clear examples for learning about different situations.

Each lab is **self-contained**, with its own Docker container and database for safe experimentation.

---

## Technology Stack

The current stack of technologies for the labs is the following:

- Frontend: HTML, CSS and JavaScript.
- Backend: PHP
- Database: PostgreSQL
- Containerization: Docker + Docker Compose

---

## Current labs and WIP

| Lab | Description | Notes |
|-----|------------|-------|
| **XSS** | Explore Cross-Site Scripting vulnerabilities, including reflected, stored, and DOM-based XSS. | Toggle between vulnerable and secure versions. |
| **CSRF** | Explore Cross-Site Request Forgery vulnerabilities and understand how attackers trick authenticated users into performing unintended actions. | WIP: Implementing a secure version of the endpoint using CSRF tokens for protection. |

---

## Getting Started

### Requirements

- [Docker](https://www.docker.com/get-started) & [Docker Compose](https://docs.docker.com/compose/install/)

### Quick Start

1. Clone the repository:

```bash
git clone https://github.com/yourusername/TrustBoundary-LABS.git
cd TrustBoundary-LABS
```

2. Change directory into one of the labs:

```bash
cd labs/<lab_name>
```
Replace `<lab_name>` with the folder of the lab you want to run (e.g., `xss`).

3. Easily deploy the container using Docker:

```bash
docker compose up
```
(You may need sudo privileges depending on your system's configuration)

4. Navigate to the following website on your browser:

```bash
http://<computer-ip>:<port>
```
The default port for all containers is 49160. You need to either stop any previous container or service running on that port or modify the port mapping in the corresponding `docker-compose.yml` file to avoid clashes.

For the intended local setup, in the _computer-ip_ field **use 127.0.0.1 instead of localhost** to ensure the browser connects through the IPv4 loopback interface. Some configurations can make localhost addressing cause connectivity issues. You may also change the IPs of the frontend and database in the corresponding .env file in order to access the deployed app via the specified IP, in which case there should be no issue.

5. Once you are done experimenting with that lab, stop and remove the container and its dependencies:

```bash
docker compose down -v --rmi all
```

## License
This repository is intended for **educational purposes only**. It may **not be used for illegal or malicious activities**.