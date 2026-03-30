# AKWABA BANK - Hexagonal Architecture Showcase

This project is a high-end digital banking demonstration built by **Samuel Ekra**. It showcases advanced software engineering principles, specifically focused on Hexagonal Architecture (Ports and Adapters), Domain-Driven Design (DDD), and Event Sourcing.

---

## English Version

### Project Overview
AKWABA BANK is a secure, reactive banking platform designed for scalability and maintainability. By decoupling the core business logic from external infrastructures (Database, UI, APIs), the system remains robust and easily testable.

### Key Technical Features
- **Hexagonal Architecture**: Strict separation of concerns between Domain, Application, and Infrastructure layers.
- **Event Sourcing**: Every state change in an account is tracked as a domain event, ensuring a perfect audit trail.
- **Modern UI/UX**: Built with a "Bento Grid" and "Glassmorphism" aesthetic using Tailwind CSS and Livewire 3.
- **Automated Notifications**: Integration with Resend API for transactional email onboarding.
- **Card Generation**: Automatic generation of secure virtual cards upon account opening.

### Prerequisites
- PHP 8.2 or higher
- Composer
- Node.js & NPM
- SQLite or PostgreSQL

### Installation Instructions
1. **Clone the repository**:
   ```bash
   git clone [repository-url]
   cd bank-hexagonal
   ```
2. **Install dependencies**:
   ```bash
   composer install
   npm install && npm run build
   ```
3. **Environment Setup**:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
4. **Database Configuration**:
   ```bash
   php artisan migrate
   ```
5. **Start the application**:
   ```bash
   php artisan serve
   ```

### Testing
This project uses Pest for testing the domain logic and repository projections.
```bash
php artisan test
```

---

## Version Française

### Présentation du Projet
AKWABA BANK est une plateforme bancaire numérique haut de gamme conçue par **Samuel Ekra**. Ce projet sert de démonstration pour des concepts d'ingénierie logicielle avancés, mettant l'accent sur la maintenabilité et la robustesse à travers l'Architecture Hexagonale.

### Points Forts Techniques
- **Architecture Hexagonale** : Séparation stricte entre le cœur de métier (Domaine) et les infrastructures externes.
- **Event Sourcing** : Chaque modification d'état est enregistrée comme un événement de domaine, garantissant une traçabilité parfaite.
- **Interface Moderne** : Design "Bento Grid" et "Glassmorphism" utilisant Tailwind CSS et Livewire 3.
- **Notifications Automatisées** : Intégration de l'API Resend pour l'envoi d'e-mails transactionnels.
- **Génération de Cartes** : Attribution automatique de cartes bancaires virtuelles à l'ouverture de compte.

### Instructions d'Installation
1. **Cloner le dépôt** :
   ```bash
   git clone [url-du-depot]
   cd bank-hexagonal
   ```
2. **Installer les dépendances** :
   ```bash
   composer install
   npm install && npm run build
   ```
3. **Configuration de l'environnement** :
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
4. **Base de données** :
   ```bash
   php artisan migrate
   ```
5. **Lancer l'application** :
   ```bash
   php artisan serve
   ```

### Tests
Le projet utilise Pest pour valider la logique métier et les projections.
```bash
php artisan test
```

---

**Developed with excellence by Samuel Ekra.**
**Développé avec excellence par Samuel Ekra.**
