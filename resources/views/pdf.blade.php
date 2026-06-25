<!DOCTYPE html>
<html>
<head>
    <title>Subir PDF</title>
</head>
<body>

<h2>Cargar PDF</h2>

<form action="{{ route('pdf.procesar') }}"
      method="POST"
      enctype="multipart/form-data">

    @csrf

    <input type="file"
           name="pdf"
           accept=".pdf"
           required>

    <br><br>

    <button type="submit">
        Generar PDF
    </button>

</form>

</body>
</html>