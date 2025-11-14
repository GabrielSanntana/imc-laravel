<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Simples de IMC</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .sidebar {
            background-color: #343a40; /* Cor escura para a barra lateral */
            color: white;
            padding: 20px;
            min-height: 100vh; /* Altura mínima de 100% da tela */
        }
        .main-content {
            padding: 30px;
            background-color: #f8f9fa;
        }
        .card-result {
            text-align: center;
            margin-bottom: 20px;
            box-shadow: 0 4px 8px rgba(0,0,0,.1);
            transition: transform 0.2s;
        }
        .card-result:hover {
            transform: translateY(-5px);
        }
        /* Cor de fundo baseada na classificação do IMC (opcional) */
        .bg-normal { background-color: #d4edda; color: #155724; }
        .bg-sobrepeso { background-color: #fff3cd; color: #856404; }
        .bg-abaixopeso { background-color: #cce5ff; color: #004085; }
        .bg-obesidade { background-color: #f8d7da; color: #721c24; }
    </style>
</head>
<body>


{{$slot}}


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>