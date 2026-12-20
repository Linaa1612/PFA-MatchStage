# PFA-MatchStage

## About the Project

**PFA-MatchStage** is an intelligent internship matching platform designed to connect students looking for internships with companies offering internship opportunities.

The platform aims to simplify the recruitment process by helping students find internship offers that match their academic background, technical skills, and professional profiles.

It also helps companies identify and select suitable candidates through an intelligent matching system.

## Main Features

- **Student Management:** Registration, authentication, and profile management.
- **Company Management:** Company profiles and internship offer management.
- **Internship Offers:** Publishing, updating, and managing internship opportunities.
- **CV Management:** Uploading and processing student resumes.
- **AI-Powered Matching:** An intelligent system that analyzes CVs and internship offers to calculate compatibility scores.
- **Candidate Matching:** Identifying the most relevant internship opportunities for each student.
- **Application Management:** Managing internship applications and their statuses.

## Architecture

The platform is developed using a **Microservices Architecture**.

Each microservice is responsible for a specific business domain and operates independently, allowing better modularity, scalability, maintainability, and separation of responsibilities.

Microservices communicate through defined APIs and exchange the information required to provide a unified platform.

## Technologies

The technologies and tools will be documented as the project develops.

## Team

This project is developed by a team of five computer engineering students.

- Younes
- Lina
- Oumaima
- Douae
- Ayoub

## Repository Structure

The repository uses the following Git branches:

- `main`: Stable and validated version of the project.
- `dev_test`: Shared integration and testing branch.
- `Younes`: Individual development branch.
- `Lina`: Individual development branch.
- `Oumaima`: Individual development branch.
- `Douae`: Individual development branch.
- `Ayoub`: Individual development branch.

## Git Workflow

1. Each team member works on their own branch.
2. Changes are pushed to GitHub regularly.
3. Pull Requests are created from individual branches to `dev_test`.
4. Changes are reviewed and tested in `dev_test`.
5. Once the integrated version is stable, a Pull Request is created from `dev_test` to `main`.
6. The project administrator reviews and validates the final changes before merging into `main`.

## Project Goal

Our goal is to develop a reliable, scalable, and intelligent platform that makes the internship search and recruitment process easier for both students and companies.