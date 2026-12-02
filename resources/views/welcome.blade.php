<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Imagen Responsiva</title>
    <style>
        /* Contenedor para centrar y limitar el ancho máximo */
        .imagen-contenedor {
            width: 100%;
            max-width: 800px; /* Ajusta este valor según necesites */
            margin: 0 auto;   /* Centra el contenedor horizontalmente */
            padding: 0 15px;  /* Un poco de espacio en los lados en móviles */
            box-sizing: border-box;
        }

        /* La imagen en sí */
        .imagen-responsiva {
            display: block;      /* Elimina el espacio inferior de las imágenes inline */
            width: 100%;         /* Ocupa todo el ancho del contenedor */
            height: auto;        /* Mantiene la proporción original */
            max-width: 100%;     /* Asegura que nunca se desborde */
            border-radius: 8px;  /* Opcional: esquinas redondeadas */
            box-shadow: 0 4px 8px rgba(0,0,0,0.1); /* Opcional: sombra suave */
        }
    </style>
</head>
<body>

    <div class="imagen-contenedor">
        <img 
            src="https://i.pinimg.com/originals/9c/36/b5/9c36b583a1506eb9c12d6d2fb14d487d.jpg" 
            alt="Imagen descriptiva" 
            class="imagen-responsiva"
            loading="lazy"
        >
    </div>

</body>
</html>