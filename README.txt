Plataforma de Transparencia del Curso — Colegio Salesiano Valparaíso
Sitio web creado por iniciativa de la tesorera del curso para mantener informados a los apoderados sobre el estado de pagos mensuales, gastos de actividades y deudas individuales. No es un sitio oficial del colegio.

¿Qué hace este sitio?
El sitio tiene 4 secciones principales accesibles desde la página de inicio:
-Información GeneralMuestra un PDF con el detalle de gastos de actividades del curso
-Pago de MensualidadTabla con el estado de pago de cada apoderado (pagó / debe) según el Excel del mes
-Consulta tu DeudaBuscador: el apoderado escribe su nombre y ve si tiene deuda pendiente
-transparencia y gastos


Estructura de archivos:
salesiano-site/
│
├── index.html              ← Página pública para apoderados
│
├── admin/
│   ├── index.html          ← Panel de administración (protegido con contraseña)
│   └── upload.php          ← Script PHP que recibe y guarda los archivos subidos
│
├── uploads/
│   ├── .htaccess           ← Bloquea el listado directo de la carpeta (no borrar)
│   ├── excel/
│   │   └── pagos.xlsx      ← Excel de pagos activo (se sobreescribe al subir uno nuevo)
│   └── pdfs/
│       ├── info-general.pdf  ← PDF de gastos e información general del curso
│       └── reglamento.pdf    ← PDF del reglamento del colegio
│
└── README.md               ← Este archivo 