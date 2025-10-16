<?php
if (!empty($_FILES['attachment'])) {
    $file = $_FILES['attachment'];

    $srcFileName = $file['name'];
    $newFilePath = __DIR__ . '/uploads/' . $srcFileName;

    $allowedExtensions = ['jpg', 'png', 'gif'];
    $extension = pathinfo($srcFileName, PATHINFO_EXTENSION);

    if (!in_array($extension, $allowedExtensions)) {
        $error = 'Загрузка файлов с таким расширением запрещена!';
    }
    elseif ($file['size'] > 8 * 1024 * 1024) {
        $error = 'Размер файла превышает 8 МБ';
    }
    elseif ($file['error'] !== UPLOAD_ERR_OK) {
        switch ($file['error']) {
            case UPLOAD_ERR_INI_SIZE:
                $error = 'Размер файла превышает значение upload_max_filesize в php.ini';
                break;
            case UPLOAD_ERR_FORM_SIZE:
                $error = 'Размер файла превышает значение MAX_FILE_SIZE в HTML-форме';
                break;
            case UPLOAD_ERR_PARTIAL:
                $error = 'Файл был загружен только частично';
                break;
            case UPLOAD_ERR_NO_FILE:
                $error = 'Файл не был загружен';
                break;
            case UPLOAD_ERR_NO_TMP_DIR:
                $error = 'Отсутствует временная папка';
                break;
            case UPLOAD_ERR_CANT_WRITE:
                $error = 'Не удалось записать файл на диск';
                break;
            case UPLOAD_ERR_EXTENSION:
                $error = 'Расширение PHP остановило загрузку файла';
                break;
            default:
                $error = 'Неизвестная ошибка при загрузке файла';
        }
    }
    elseif (file_exists($newFilePath)) {
        $error = 'Файл с таким именем уже существует';
    }
    else {
        $imageInfo = getimagesize($file['tmp_name']);
        if ($imageInfo === false) {
            $error = 'Файл не является изображением';
        } else {
            $width = $imageInfo[0];
            $height = $imageInfo[1];

            if ($width > 1280 || $height > 720) {
                $error = 'Размер изображения не должен превышать 1280x720 пикселей';
            } else {
                if (!move_uploaded_file($file['tmp_name'], $newFilePath)) {
                    $error = 'Ошибка при загрузке файла';
                } else {
                    $result = '/uploads/' . $srcFileName;
                }
            }
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Загрузка файла</title>
</head>
<body>
<?php if (!empty($error)): ?>
    <div style="color: red;"><?= htmlspecialchars($error) ?></div>
<?php elseif (!empty($result)): ?>
    <div style="color: green;">Файл успешно загружен: <?= htmlspecialchars($result) ?></div>
<?php endif; ?>
<br>
<form action="" method="post" enctype="multipart/form-data">
    <input type="file" name="attachment">
    <input type="submit" value="Загрузить">
</form>
</body>
</html>
