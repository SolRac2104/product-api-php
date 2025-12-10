# 🧩 Product API – PHP + JWT + Docker

API REST para gestión de productos, diseñada con arquitectura limpia, autenticación JWT 
y un entorno Docker listo para ejecutar en cualquier entorno. Proyecto ideal para demostrar 
habilidades de backend, seguridad y despliegue moderno con contenedores.

## 🚀 Características principales
- Autenticación con **JWT** (login + expiración + payload firmado)
- CRUD de productos (GET / POST)
- Arquitectura modular: Controllers, Services, Models
- Configuración mediante variables de entorno (.env)
- Docker Compose para levantar API + MySQL
- Código limpio y escalable

## 🧱 Arquitectura del proyecto

product-api/
│
├── app/
│   ├── controllers/        # Lógica de endpoints
│   ├── models/             # Acceso a la base de datos
│   ├── services/           # Autenticación y lógica de negocio
│   └── middleware/         # Validación JWT
│
├── public/
│   └── index.php           # Enrutador principal
│
├── docker/
│   ├── php/                # Dockerfile PHP-Apache
│
├── docker-compose.yml
├── .env.example
└── README.md

## 🐳 Levantar el proyecto con Docker

```bash
docker-compose up -d --build
```

La API queda disponible en:

- http://localhost:8000

MySQL queda en:

- localhost:3307

## 🔐 Endpoints

### 1️⃣ Login – obtener JWT
**POST** `/login`

Body:
```json
{
  "user": "admin",
  "password": "admin123"
}
```

### 2️⃣ Obtener productos (público)
**GET** `/products`

### 3️⃣ Crear producto (requiere token)
**POST** `/products`

Headers:
```
Authorization: Bearer <token>
```

Body:
```json
{
  "name": "Laptop",
  "price": 1200
}
```

## 🛠 Tecnologías

- PHP 8
- JWT (firebase/php-jwt)
- MySQL 8
- Docker y Docker Compose
- Arquitectura MVC simple

## 👨‍💻 Autor
**Carlos Medina**  
Solution Architect & Backend Developer
