# Loads .env file to define fallbacks for required env variables
-   { resource: 'bootstrap.php' }

imports:
    - { resource: 'services.yaml' }
    - { resource: 'packages/*.yaml' }
    - { resource: 'packages/%kernel.environment%/*.yaml' }

parameters:
    locale: 'es'

framework:
    default_locale: '%locale%'
    translator:
        default_path: '%kernel.project_dir%/translations'
        fallbacks:
            - '%locale%'

when@test:
    imports:
        - { resource: 'services_test.yaml' }
