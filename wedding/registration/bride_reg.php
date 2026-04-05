<?php
   include('../action.php');
   if (!isset($_SESSION['name'])) {
       header('location:../index.php');
   }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bride Registration</title>
    <link rel="stylesheet" href="../lib/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../lib/font-awesome/css/font-awesome.min.css">
    <style>
        body { background: #fdf5f8; font-family: "Poppins", sans-serif; }
        .main { display: flex; align-items: center; justify-content: center; min-height: 100vh; padding: 20px; }
        .card { border: none; border-radius: 20px; box-shadow: 0 15px 35px rgba(232, 62, 140, 0.1); width: 100%; max-width: 500px; overflow: hidden; }
        .card-header { background: linear-gradient(135deg, #e83e8c, #ff758c); color: white; text-align: center; padding: 30px; border: none; }
        .card-body { padding: 40px; background: white; }
        .form-control { border-radius: 10px; padding: 12px 20px; border: 1px solid #fce4ec; margin-bottom: 20px; transition: all 0.3s; }
        .form-control:focus { box-shadow: 0 0 0 0.2rem rgba(232, 62, 140, 0.25); border-color: #e83e8c; }
        .btn-submit { background: #e83e8c; color: white; border-radius: 10px; padding: 12px; font-weight: bold; width: 100%; border: none; transition: 0.3s; margin-top: 10px; }
        .btn-submit:hover { background: #d81b60; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(232, 62, 140, 0.4); }
        .label-text { font-weight: 600; color: #495057; margin-bottom: 8px; display: block; font-size: 0.9rem; }
    </style>
</head>
<body>
    <div class="main">
        <div class="card">
            <div class="card-header">
                <i class="fa fa-female fa-3x mb-3"></i>
                <h2 class="font-weight-bold mb-0">Bride Registration</h2>
                <p class="mb-0 opacity-80">Enter manual client details</p>
            </div>
            <div class="card-body">
                <form action="../action.php" method="POST">
                    <div class="form-group">
                        <label class="label-text">Client Name</label>
                        <input type="text" class="form-control" name="name" placeholder="Full name of client" required>
                    </div>
                    <div class="form-group">
                        <label class="label-text">Bride Name</label>
                        <input type="text" class="form-control" name="dlname" placeholder="Full name of bride" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="label-text">Wedding Date</label>
                                <input type="date" class="form-control" name="date" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="label-text">No. of Persons</label>
                                <input type="number" class="form-control" name="pno" placeholder="0" required>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="label-text">Total Cost (₹)</label>
                        <input type="number" class="form-control" name="total_cost" placeholder="Enter total contract value" required>
                    </div>
                    
                    <!-- Hidden Groom Name for DB structure compatibility -->
                    <input type="hidden" name="dname" value="">
                    <!-- Hidden Client Type -->
                    <input type="hidden" name="client_type" value="Bride">

                    <button type="submit" name="submit" class="btn-submit">
                        SAVE BRIDE DETAILS <i class="fa fa-chevron-right ml-2 text-white"></i>
                    </button>
                    <div class="text-center mt-3">
                        <a href="../dasboard.php" class="text-muted small"><i class="fa fa-arrow-left mr-1"></i> Back to Dashboard</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
