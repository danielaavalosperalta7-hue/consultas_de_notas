<?php
session_start();
error_reporting(0);
include('includes/config.php');
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Resultados del Estudiante</title>
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #3d86ed 0%, #6bc1ff 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Arial, sans-serif;
        }
        .result-card {
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 8px 32px rgba(61, 134, 237, 0.15);
            padding: 2.5rem 2rem;
            margin-top: 2rem;
        }
        .result-title {
            color: #3d86ed;
            font-weight: 700;
        }
        .result-table th, .result-table td {
            text-align: center;
            vertical-align: middle;
        }
        .back-link {
            color: #3d86ed;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.2s;
        }
        .back-link:hover {
            color: #2357a5;
            text-decoration: underline;
        }
        .alert {
            margin-top: 1.5rem;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="result-card shadow-lg">
                    <div class="text-center mb-4">
                        <h1 class="result-title">
                            <span class="text-primary">&lt;</span>
                            Resultados
                            <span class="text-primary">&gt;</span>
                            <span class="text-warning">Estudiante</span>
                        </h1>
                        <hr>
                    </div>
                    <?php
                    $rollid = $_POST['rollid'];
                    $classid = $_POST['class'];
                    $_SESSION['rollid'] = $rollid;
                    $_SESSION['classid'] = $classid;

                    $qery = "SELECT tblstudents.StudentName, tblstudents.RollId, tblstudents.RegDate, tblstudents.StudentId, tblstudents.Status, tblclasses.ClassName, tblclasses.Section
                             FROM tblstudents
                             JOIN tblclasses ON tblclasses.id = tblstudents.ClassId
                             WHERE tblstudents.RollId = :rollid AND tblstudents.ClassId = :classid";
                    $stmt = $dbh->prepare($qery);
                    $stmt->bindParam(':rollid', $rollid, PDO::PARAM_STR);
                    $stmt->bindParam(':classid', $classid, PDO::PARAM_STR);
                    $stmt->execute();
                    $resultss = $stmt->fetchAll(PDO::FETCH_OBJ);

                    if ($stmt->rowCount() > 0) {
                        foreach ($resultss as $row) {
                    ?>
                        <div class="mb-4">
                            <p><strong>Nombre del Estudiante:</strong> <?= htmlentities($row->StudentName) ?></p>
                            <p><strong>ID Roll:</strong> <?= htmlentities($row->RollId) ?></p>
                            <p><strong>Año Lectivo:</strong> <?= htmlentities($row->ClassName) ?> (<?= htmlentities($row->Section) ?>)</p>
                        </div>
                    <?php
                        }
                    ?>
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover result-table">
                            <thead class="table-primary">
                                <tr>
                                    <th>#</th>
                                    <th>Materia</th>
                                    <th>Calificación</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $query = "SELECT t.StudentName, t.RollId, t.ClassId, t.marks, SubjectId, tblsubjects.SubjectName
                                          FROM (SELECT sts.StudentName, sts.RollId, sts.ClassId, tr.marks, SubjectId
                                                FROM tblstudents as sts
                                                JOIN tblresult as tr ON tr.StudentId = sts.StudentId) as t
                                          JOIN tblsubjects ON tblsubjects.id = t.SubjectId
                                          WHERE (t.RollId = :rollid AND t.ClassId = :classid)";
                                $query = $dbh->prepare($query);
                                $query->bindParam(':rollid', $rollid, PDO::PARAM_STR);
                                $query->bindParam(':classid', $classid, PDO::PARAM_STR);
                                $query->execute();
                                $results = $query->fetchAll(PDO::FETCH_OBJ);
                                $cnt = 1;
                                $totlcount = 0;
                                $countrow = $query->rowCount();
                                if ($countrow > 0) {
                                    foreach ($results as $result) {
                                ?>
                                <tr>
                                    <th scope="row"><?= $cnt ?></th>
                                    <td><?= htmlentities($result->SubjectName) ?></td>
                                    <td><?= htmlentities($totalmarks = $result->marks) ?></td>
                                </tr>
                                <?php
                                        $totlcount += $totalmarks;
                                        $cnt++;
                                    }
                                    $outof = ($cnt - 1) * 100;
                                ?>
                                <tr class="table-info">
                                    <th colspan="2">Total</th>
                                    <td><strong><?= htmlentities($totlcount) ?></strong> de <strong><?= htmlentities($outof) ?></strong></td>
                                </tr>
                                <tr class="table-warning">
                                    <th colspan="2">Porcentaje</th>
                                    <td><strong><?= round($totlcount * 100 / $outof, 2) ?> %</strong></td>
                                </tr>
                                <?php
                                } else {
                                ?>
                                <tr>
                                    <td colspan="3">
                                        <div class="alert alert-warning mb-0" role="alert">
                                            <i class="fa fa-exclamation-triangle"></i>
                                            <strong>Importante:</strong> Aún no se han declarado tus resultados.
                                        </div>
                                    </td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                    <?php
                    } else {
                    ?>
                    <div class="alert alert-danger text-center" role="alert">
                        <i class="fa fa-times-circle"></i>
                        <strong>Hubo inconvenientes:</strong> ID Roll inválido.
                    </div>
                    <?php } ?>
                    <div class="mt-4">
                        <a href="index.php" class="back-link">
                            <i class="fa fa-arrow-left"></i> Volver
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
