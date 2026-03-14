<?php
include('./conn.php');

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Users Table</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        body {
            background: linear-gradient(135deg, #1f4037, #99f2c8);
            min-height: 100vh;
            padding: 40px;
            font-family: 'Segoe UI', sans-serif;
        }

        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            animation: fadeIn 0.8s ease;
        }

        .table tbody tr {
            transition: all .3s ease;
        }

        .table tbody tr:hover {
            transform: scale(1.01);
            background: #f8f9fa;
        }

        .btn {
            transition: 0.3s;
        }

        .btn:hover {
            transform: translateY(-2px);
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>

</head>

<?php

$query = "select * from loginregister.users";
$result = mysqli_query($connection, $query);

?>

<body>

    <div class="container">
        <div class="card p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h3 class="fw-bold">All Users Data</h3>
                <button class="btn btn-primary">
                    <i class="bi bi-person-plus"></i> Add Data
               </button>
            </div>

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Full Name</th>
                            <th>Email</th>
                            <th>Password</th>
                            <th width="250">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                    <?php

                        while($row = mysqli_fetch_assoc($result)){

                            echo "
                            
                             <tr>
                                   <td>".$row['id']."</td>
                                   <td>".$row['fullname']."</td>
                                  <td>".$row['email']."</td>
                                <td>".$row['password']."</td>
                            
                                <td>

                                <button class='btn btn-sm btn-warning'>
                                    <i class='bi bi-pencil'></i> Edit
                                </button>

                                <button class='btn btn-sm btn-danger'>
                                    <i class='bi bi-trash'></i> Delete
                                </button>

                                </td>
                        </tr>

                            
                            
                            
                            
                            
                            ";


                        }
                    
                    ?>
                      

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</body>

</html>