#  Servicio REST – Detección de Contenido en Imágenes

## Descripción

Este servicio REST desarrollado en PHP permite analizar imágenes para detectar contenido adulto utilizando la API externa de Imagga.

El servicio implementa una arquitectura orientada a servicios (SOA), exponiendo endpoints REST que pueden ser consumidos desde herramientas como Postman o integrados en otros sistemas.

---

## URL Base

URL

---

## Parámetros generales

| Parámetro   | Tipo   | Descripción |
|------------|--------|------------|
| accion     | string | Define el servicio a ejecutar |
| image_url  | string | URL de la imagen a analizar (GET) |
| imagen     | file   | Archivo de imagen a subir (POST) |

---

## Servicios disponibles

### 1. Analizar contenido (sin tags)

**Acción:** analizar_contenido  
**Método:** GET  

**Ejemplo:**
GET ?accion=analizar_contenido&image_url=https://imagga.com/static/images/nsfw/model-4529804_640.jpg

---

### 2. Analizar contenido con tags

**Acción:** analizar_tags  
**Método:** GET  

**Ejemplo:**
GET ?accion=analizar_tags&image_url=https://imagga.com/static/images/nsfw/model-4529804_640.jpg

---

### 3. Analizar imagen subida (upload)

**Acción:** analizar_imagen_upload  
**Método:** POST  

**Configuración en Postman:**
Body → form-data  
Key: imagen (File)

---

### 4. Health Check

**Acción:** health  
**Método:** GET  

---

## Arquitectura

Cliente (Postman) → Servicio REST (PHP) → API Imagga → Servicio REST → Cliente

---

## Tecnologías utilizadas

- PHP
- cURL
- API REST (Imagga)
- Postman

---

## Conclusión

El servicio demuestra la implementación de una arquitectura SOA mediante REST, permitiendo la integración con APIs externas y el análisis automatizado de contenido en imágenes.
