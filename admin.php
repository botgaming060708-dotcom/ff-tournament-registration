<?php
session_start();

if (!isset($_SESSION["admin_logged_in"])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard</title>

    <link rel="stylesheet" href="../css/style.css">

</head>

<body>

<nav>

    <div class="logo">
        🔥 ADMIN DASHBOARD
    </div>

    <div class="nav-links">
        <a href="../index.html">Home</a>
    </div>

</nav>


<div class="admin-container">

    <h1>REGISTERED TEAMS</h1>
    <a href="logout.php" class="logout-btn">LOGOUT</a>

    <!-- TABLE START -->
    <div class="table-wrapper">

        <table class="admin-table">

            <thead>

                <tr>
                    <th>ID</th>
                    <th>Team Name</th>
                    <th>Leader</th>
                    <th>UID</th>
                    <th>Phone</th>
                    <th>Player 2</th>
                    <th>Player 3</th>
                    <th>Player 4</th>
                    <th>Action</th>
                </tr>

            </thead>

            <tbody id="teamTable">

                <!-- Team data will appear here -->

            </tbody>

        </table>

    </div>
    <!-- TABLE END -->

</div>


<script>

fetch("../backend/get_teams.php")

.then(response => {

    if (!response.ok) {
        throw new Error("Failed to load teams");
    }

    return response.json();
})

.then(data => {

    console.log("Teams:", data);

    const table = document.getElementById("teamTable");

    table.innerHTML = "";

    if (data.length === 0) {

        table.innerHTML = `
            <tr>
                <td colspan="9">No teams registered yet</td>
            </tr>
        `;

        return;
    }

    data.forEach(team => {

        const row = document.createElement("tr");

        row.innerHTML = `
            <td>${team.id}</td>
            <td>${team.team_name}</td>
            <td>${team.leader_name}</td>
            <td>${team.freefire_uid}</td>
            <td>${team.phone}</td>
            <td>${team.player2 || "-"}</td>
            <td>${team.player3 || "-"}</td>
            <td>${team.player4 || "-"}</td>
            <td>
                <button class="delete-btn" onclick="deleteTeam(${team.id})">
                    DELETE
                </button>
            </td>
        `;

        table.appendChild(row);

    });

})

.catch(error => {

    console.error("Error:", error);

    document.getElementById("teamTable").innerHTML = `
        <tr>
            <td colspan="9">Error loading teams</td>
        </tr>
    `;

});


function deleteTeam(id) {

    if (!confirm("Are you sure you want to delete this team?")) {
        return;
    }

    fetch("../backend/delete_team.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body: "id=" + id
    })

    .then(response => response.json())

    .then(data => {

        if (data.success) {
            alert("Team deleted successfully!");
            location.reload();
        } else {
            alert("Error: " + data.message);
        }

    })

    .catch(error => {
        console.error(error);
        alert("Server error!");
    });

}

</script>

</body>
</html>