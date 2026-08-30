const form = document.getElementById("registrationForm");

form.addEventListener("submit", async function (event) {

    event.preventDefault();

    const data = {

        team_name:
            document.getElementById("team_name").value,

        leader_name:
            document.getElementById("leader_name").value,

        freefire_uid:
            document.getElementById("freefire_uid").value,

        phone:
            document.getElementById("phone").value,

        player2:
            document.getElementById("player2").value,

        player3:
            document.getElementById("player3").value,

        player4:
            document.getElementById("player4").value
    };


    const message = document.getElementById("message");

    message.innerHTML = "Registering...";


    try {

        const response = await fetch(
            "backend/register.php",
            {
                method: "POST",

                headers: {
                    "Content-Type": "application/json"
                },

                body: JSON.stringify(data)
            }
        );


        const result = await response.json();


        message.innerHTML = result.message;


        if (result.success) {

            message.style.color = "#00ff88";

            form.reset();

        } else {

            message.style.color = "red";

        }

    }

    catch (error) {

        message.innerHTML =
            "Server connection error!";

        message.style.color = "red";

        console.error(error);

    }

});