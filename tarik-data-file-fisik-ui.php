<!-- filepath: \\int-apps02.intiland.com\laragon\www\Document_Archive\tarik-data-file-fisik-ui.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Get Folder Data</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        #progressBar {
            display: none;
            margin-top: 20px;
        }
        #result {
            margin-top: 20px;
        }
    </style>
</head>
<body class="p-4">
    <div class="container">
        <h3>Get All Folders and Parents</h3>
        <button id="getDataBtn" class="btn btn-primary">Get Data</button>
        <div id="progressBar" class="progress">
            <div class="progress-bar progress-bar-striped progress-bar-animated" 
                 role="progressbar" style="width: 100%"></div>
        </div>
        <div id="result"></div>
    </div>
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script>
    $('#getDataBtn').on('click', function() {
        $('#result').html('');
        $('#progressBar').show();
        $.ajax({
            url: 'tarik-data-file-fisik.php',
            method: 'GET',
            success: function(data) {
                $('#progressBar').hide();
                $('#result').html(data);
            },
            error: function() {
                $('#progressBar').hide();
                $('#result').html('<div class="alert alert-danger">Failed to get data.</div>');
            }
        });
    });
    </script>
</body>
</html>