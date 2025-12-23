Write-Host "🏗️ Creando estructura completa de PROCOMPITE..."

New-Item -ItemType Directory -Force -Path "app/Http/Controllers/Api/V1" | Out-Null
New-Item -ItemType Directory -Force -Path "app/Http/Requests/Api/V1/Auth" | Out-Null
New-Item -ItemType Directory -Force -Path "app/Http/Requests/Api/V1/Convocatoria" | Out-Null
New-Item -ItemType Directory -Force -Path "app/Http/Requests/Api/V1/Comunicado" | Out-Null
New-Item -ItemType Directory -Force -Path "app/Http/Requests/Api/V1/AEO" | Out-Null
New-Item -ItemType Directory -Force -Path "app/Http/Requests/Api/V1/PlanNegocio" | Out-Null
New-Item -ItemType Directory -Force -Path "app/Http/Requests/Api/V1/Evaluacion" | Out-Null
New-Item -ItemType Directory -Force -Path "app/Http/Requests/Api/V1/Reporte" | Out-Null
New-Item -ItemType Directory -Force -Path "app/Http/Requests/Api/V1/Configuracion" | Out-Null
New-Item -ItemType Directory -Force -Path "app/Http/Requests/Api/V1/Ubigeo" | Out-Null
New-Item -ItemType Directory -Force -Path "app/Http/Requests/Api/V1/Usuario" | Out-Null

New-Item -ItemType Directory -Force -Path "app/Http/Resources/Api/V1" | Out-Null
New-Item -ItemType Directory -Force -Path "app/Http/Middleware" | Out-Null
New-Item -ItemType Directory -Force -Path "app/Traits" | Out-Null
New-Item -ItemType Directory -Force -Path "app/Rules" | Out-Null
New-Item -ItemType Directory -Force -Path "app/Policies" | Out-Null
New-Item -ItemType Directory -Force -Path "app/Models" | Out-Null
New-Item -ItemType Directory -Force -Path "app/Events" | Out-Null
New-Item -ItemType Directory -Force -Path "app/Listeners" | Out-Null
New-Item -ItemType Directory -Force -Path "app/Services" | Out-Null
New-Item -ItemType Directory -Force -Path "app/Helpers" | Out-Null

New-Item -ItemType Directory -Force -Path "routes/api/v1" | Out-Null
New-Item -ItemType Directory -Force -Path "database/seeders" | Out-Null
New-Item -ItemType Directory -Force -Path "database/factories" | Out-Null

New-Item -ItemType Directory -Force -Path "storage/app/public/convocatorias" | Out-Null
New-Item -ItemType Directory -Force -Path "storage/app/public/comunicados" | Out-Null
New-Item -ItemType Directory -Force -Path "storage/app/public/planes" | Out-Null
New-Item -ItemType Directory -Force -Path "storage/app/public/documentos" | Out-Null
New-Item -ItemType Directory -Force -Path "storage/app/public/perfiles" | Out-Null

Write-Host "✅ Estructura de directorios creada"
