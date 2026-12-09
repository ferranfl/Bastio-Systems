<p align="center"><img src="docs/img/bastiosystems_horizontal.svg" alt="BastióSystems" width="420"></p>

# BastióSystems – Resiliencia en contenedores

Infraestructura web resiliente para pymes basada en Docker: servidor web, aplicación, base de datos, copias de seguridad automatizadas y monitorización en un nodo separado.

Proyecto final del CFGS **Administració de Sistemes Informàtics en Xarxa (ASIX)** · Institut Puig Castellar · curso 2026-27.

## Arquitectura

| Nodo | IP | Función | Servicios |
|---|---|---|---|
| Nodo 1 – Producción | 192.168.64.4 | Aloja la aplicación | Nginx, PHP, PostgreSQL |
| Nodo 2 – Monitorización | 192.168.64.6 | Vigila el Nodo 1 y custodia los backups | Prometheus, Grafana |

Ambos nodos: Ubuntu Server 26.04 LTS (ARM64) virtualizado con UTM, Docker Engine y Docker Compose.

## Estructura del repositorio

```
.
├── app/                  Aplicación web PHP (login, dashboard, simulador, historial)
│   ├── public/           Ficheros servidos por Nginx
│   └── src/              Lógica PHP (conexión BD, sesiones, roles)
├── nginx/
│   ├── conf.d/           Configuración de los sitios
│   └── ssl/              Certificados (no se suben a GitHub)
├── php/                  Imagen/configuración de PHP-FPM
├── postgres/init/        Scripts SQL de creación de la base de datos
├── scripts/backup/       Copias de seguridad (pg_dump, WAL) y transferencia al Nodo 2
├── monitoring/
│   ├── prometheus/       Configuración de Prometheus (Nodo 2)
│   └── grafana/          Dashboards y data sources (Nodo 2)
├── docs/                 Documentación e imágenes
├── .env.example          Plantilla de variables de entorno (copiar a .env)
└── .gitignore
```

## Seguridad

Este repositorio **no contiene secretos**: las contraseñas van en `.env`, y las claves SSH, los certificados, los backups y los datos de los volúmenes están excluidos en `.gitignore`.

## Puesta en marcha

*(Se completará a medida que avancen los sprints.)*
