document.addEventListener("DOMContentLoaded", function () {
  const editLessonForm = document.getElementById("editLessonForm");

  // event listener for form submission
  editLessonForm.addEventListener("submit", function (event) {
    event.preventDefault(); // preventing the form from submitting traditionally (page reload)

    const formData = new FormData(editLessonForm); // FormData object from the form data

    // fetch to submit the form data via AJAX
    fetch("./lessons/edit_lesson.php", {
      method: "POST",
      body: formData, // send the form data to the PHP script
    })
      .then((response) => response.json()) //JSON response from the PHP script
      .then((data) => {
        const responseMessage = document.getElementById("responseMessage");
        responseMessage.innerHTML = data.message; // show success or error message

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
        const responseMessage = document.getElementById("responseMessage");
        responseMessage.innerHTML =
          "An error occurred while updating the lesson.";
      });
  });
});
