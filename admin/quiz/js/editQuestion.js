document.addEventListener("DOMContentLoaded", function () {
  const editQuestionForm = document.getElementById("editQuestionForm");

  editQuestionForm.addEventListener("submit", function (event) {
    event.preventDefault(); // prevent form submission
    const formData = new FormData(editQuestionForm); // collect form data

    fetch("./quiz/edit_question.php", {
      method: "POST",
      body: formData, // sending the form data to PHP
    })
      .then((response) => response.json()) // JSON response
      .then((data) => {
        const responseMessage = document.getElementById(
          "responseMessageQuestion"
        );
        responseMessage.innerHTML = data.message; // message from response

        if (data.status === "success") {
          setTimeout(() => {
            location.reload();
            // reload the page after a successful update
          }, 1000);
          // delaying the refresh by 1 second to give users time to see the success message
        }
      })
      .catch((error) => {
        console.error("Error:", error);
        const responseMessage = document.getElementById(
          "responseMessageQuestion"
        );
        responseMessage.innerHTML =
          "An error occurred while updating the question.";
      });
  });
});