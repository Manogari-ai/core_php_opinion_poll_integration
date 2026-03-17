<?php
session_start();

// Dummy user id for session
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Fetch poll questions from Python API
$apiUrl = 'http://127.0.0.1:8001/api/questions/';
$questionsJson = file_get_contents($apiUrl);

// Decode JSON safely
$questions = json_decode($questionsJson, true);
?>


<!DOCTYPE html>
<html>

<head>
    <link rel="shortcut icon" href="img/lifestyleStore.png" />
    <title>Projectworlds Store</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- latest compiled and minified CSS -->
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css" type="text/css">
    <!-- jquery library -->
    <script type="text/javascript" src="bootstrap/js/jquery-3.2.1.min.js"></script>
    <!-- Latest compiled and minified javascript -->
    <script type="text/javascript" src="bootstrap/js/bootstrap.min.js"></script>
    <!-- External CSS -->
    <link rel="stylesheet" href="css/style.css" type="text/css">
</head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    .poll-wrapper {
        display: flex;
        justify-content: center;
        align-items: center;
        margin-top: 50px;
    }

    .poll-card {
        background: #ffffff;
        border-radius: 15px;
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
        padding: 30px;
        width: 450px;
        transition: 0.3s;
    }

    .poll-header {
        font-size: 22px;
        font-weight: 600;
        margin-bottom: 20px;
        color: #333;
    }

    .poll-option {
        display: block;
        background: #f8f9fa;
        padding: 14px;
        border-radius: 10px;
        margin-bottom: 12px;
        cursor: pointer;
        transition: 0.3s;
        border: 1px solid #eee;
    }

    .poll-option:hover {
        background: #e9f3ff;
        border-color: #0d6efd;
    }

    .poll-option input {
        margin-right: 10px;
    }

    .poll-buttons {
        display: flex;
        justify-content: space-between;
        margin-top: 20px;
    }
</style>

<body>
    <div>
        <?php
        require 'header.php';
        ?>
        <div id="bannerImage">
            <div class="container">
                <center>
                    <div id="bannerContent">
                        <h1>We sell .</h1>
                        <p>Flat 40% OFF on all premium brands.</p>
                        <a href="products.php" class="btn btn-danger">Shop Now</a>
                    </div>
                </center>
            </div>
        </div>
        <div class="container">
            <div class="row">
                <div class="col-xs-4">
                    <div class="thumbnail">
                        <a href="products.php">
                            <img src="img/camera.jpg" alt="Camera">
                        </a>
                        <center>
                            <div class="caption">
                                <p id="autoResize">Cameras</p>
                                <p>Choose among the best available in the world.</p>
                            </div>
                        </center>
                    </div>
                </div>
                <div class="col-xs-4">
                    <div class="thumbnail">
                        <a href="products.php">
                            <img src="img/watch.jpg" alt="Watch">
                        </a>
                        <center>
                            <div class="caption">
                                <p id="autoResize">Watches</p>
                                <p>Original watches from the best brands.</p>
                            </div>
                        </center>
                    </div>
                </div>
                <div class="col-xs-4">
                    <div class="thumbnail">
                        <a href="products.php">
                            <img src="img/shirt.jpg" alt="Shirt">
                        </a>
                        <center>
                            <div class="caption">
                                <p id="autoResize">Shirts</p>
                                <p>Our exquisite collection of shirts.</p>
                            </div>
                        </center>
                    </div>
                </div>
            </div>
        </div>



        <div class="container mt-5">

            <!-- <h3 class="mb-4">Opinion Poll</h3> -->

            <div class="poll-wrapper">

                <form id="pollForm">

                    <?php foreach ($questions as $index => $q): ?>

                        <div class="poll-card question-card"
                            data-index="<?php echo $index; ?>"
                            style="<?php echo $index == 0 ? '' : 'display:none'; ?>">

                            <div class="poll-header">
                                <?php echo $q['question_text']; ?>
                            </div>

                            <?php foreach ($q['choices'] as $choice): ?>

                                <label class="poll-option">

                                    <input type="radio"
                                        name="choice_id_<?php echo $index; ?>"
                                        value="<?php echo $choice['id']; ?>">

                                    <?php echo $choice['choice_text']; ?>

                                </label>

                            <?php endforeach; ?>

                            <div class="poll-buttons">

                                <?php if ($index > 0) { ?>

                                    <button type="button" class="btn btn-secondary prevQuestion">
                                        Previous
                                    </button>

                                <?php } ?>

                                <?php if ($index < count($questions) - 1) { ?>

                                    <button type="button" class="btn btn-primary nextQuestion">
                                        Next
                                    </button>

                                <?php } else { ?>

                                    <button type="button" class="btn btn-success submitVote">
                                        Vote
                                    </button>

                                <?php } ?>

                            </div>

                        </div>

                    <?php endforeach; ?>

                </form>

            </div>

        </div>




        <br><br> <br><br><br><br>
        <footer class="footer">
            <div class="container">
                <center>
                    <p>Copyright &copy <a href="https://projectworlds.in">Projectworlds</a> Store. All Rights Reserved.</p>
                    <p>This website is developed by Yugesh Verma</p>
                </center>
            </div>
        </footer>
    </div>
</body>

</html>


<script>
    let current = 0;
    let total = $(".question-card").length;


    // NEXT BUTTON
    $(".nextQuestion").click(function() {

        let card = $(this).closest(".question-card");
        let selected = card.find("input[type='radio']:checked").val();

        if (!selected) {
            alert("Please select an option");
            return;
        }

        card.hide();

        current++;

        $(".question-card[data-index='" + current + "']").show();

    });


    // PREVIOUS BUTTON
    $(".prevQuestion").click(function() {

        let card = $(this).closest(".question-card");

        card.hide();

        current--;

        $(".question-card[data-index='" + current + "']").show();

    });


    // SUBMIT VOTE
    $(".submitVote").click(function() {

        let formData = $("#pollForm").serialize();
        let user_id = "<?php echo $_SESSION['user_id']; ?>";

        $.ajax({

            url: "ajax/vote_ajax.php",
            method: "POST",
            data: formData + "&user_id=" + user_id,

            success: function(response) {

                let data = JSON.parse(response);

                if (data.message) {
                    alert(data.message);
                    location.reload();
                }

            }

        });

    });
</script>