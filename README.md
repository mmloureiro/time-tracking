# Sistema de Control de Tiempo para Empleados

Monolito Modular con Arquitectura Hexagonal construido con PHP 8.3 y Symfony 6.4

## 🏗️ Arquitectura

Este proyecto sigue los principios de **Domain-Driven Design (DDD)** y **Arquitectura Hexagonal** organizados en un **Monolito Modular**.

### Estructura de Módulos

```
src/
├── Shared/              # Shared Kernel - Componentes compartidos
│   ├── Domain/
│   ├── Application/
│   └── Infrastructure/
├── TimeTracking/        # Módulo de Control de Tiempo
│   ├── Domain/
│   ├── Application/
│   └── Infrastructure/
└── Employees/           # Módulo de Empleados
    ├── Domain/
    ├── Application/
    └── Infrastructure/
```

### Capas por Módulo

- **Domain**: Entidades, Value Objects, Repositorios (interfaces), Eventos de Dominio
- **Application**: Casos de Uso, DTOs, Servicios de Aplicación
- **Infrastructure**: Implementaciones de Repositorios, Controladores, Persistencia

## 🚀 Requisitos

- Docker & Docker Compose
- Make

## 📦 Instalación

```bash
# Construir e instalar el proyecto
make install

# Instalar dependencias de Composer
make composer c=install

# Crear la base de datos
make console c="doctrine:database:create"

# Ejecutar migraciones
make console c="doctrine:migrations:migrate"
```

## 🛠️ Comandos Útiles

```bash
# Iniciar contenedores
make start

# Detener contenedores
make stop

# Entrar al contenedor PHP
make bash

# Ver logs
make logs

# Ejecutar tests
make tests

# Verificar calidad de código
make composer c="quality"

# Corregir estilo de código
make composer c="cs-fix"

# Análisis estático con PHPStan
make composer c="phpstan"
```

## 🧪 Testing

```bash
# Ejecutar todos los tests
make composer c="test"

# Tests con cobertura
make composer c="test:coverage"
```

## 📚 Dependencias Principales

- **Symfony 6.4**: Framework principal
- **Doctrine ORM 3.0**: Persistencia y mapeo objeto-relacional
- **Symfony Messenger**: Bus de comandos y eventos
- **Symfony UID**: Generación de UUIDs para identificadores
- **PHPUnit 10**: Testing
- **PHPStan**: Análisis estático
- **PHP CS Fixer**: Estilo de código

## 🌐 Acceso

- **Aplicación**: http://localhost:8080
- **Base de Datos**: localhost:5432
  - Usuario: `app_user`
  - Password: `app_password`
  - Database: `app_db`

## 📖 Convenciones

- **Strict Types**: Todos los archivos PHP usan `declare(strict_types=1)`
- **PSR-12**: Estándar de código
- **PHPStan Level 8**: Nivel máximo de análisis estático
- **Mapeo XML**: Doctrine usa XML para mapeo de entidades (desacoplamiento del dominio)

## 🎯 Bounded Contexts

### TimeTracking
Gestión de tiempos trabajados, entradas/salidas, reportes de horas.

### Employees
Gestión de empleados, departamentos, roles.

### Shared
Componentes compartidos entre módulos: Value Objects comunes, eventos base, excepciones, etc.

---

**Desarrollado con ❤️ siguiendo principios de Clean Architecture y DDD**
