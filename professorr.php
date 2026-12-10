
 <!-- FirstName: Djaafar
 LastName : souyeb
 L3 ISIL Group: 5 -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    



<!DOCTYPE html>
<html>
<head>
    <title>Attendance Management</title>
</head>

<body>

    <h2>Attendance Management</h2>

    <label>Select Session:</label>

    <select id="session_id">

        <option value="">Select a session</option>
        <option value="1">Session 1</option>
        <option value="2">Session 2</option>
        <option value="3">Session 3</option>

    </select>

    <br><br>

    <table border="1">

        <thead>
            <tr>
                <th>Student Name</th>
                <th>Attendance Status</th>
            </tr>
        </thead>

        <tbody id="attendance_data">

        </tbody>

    </table>


    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <script>

    $(document).ready(function() {

        $("#session_id").change(function() {

            var session_id = $(this).val();

            if (session_id == "") {
                $("#attendance_data").html("");
                return;
            }

            $.ajax({

                url: "get_attendance.php",
                type: "POST",

                data: {
                    session_id: session_id
                },

                success: function(response) {

                    $("#attendance_data").html(response);

                },

                error: function() {

                    alert("Error loading attendance data");

                }

            });

        });

    });

    </script>

</body>
</html>




</body>
</html>