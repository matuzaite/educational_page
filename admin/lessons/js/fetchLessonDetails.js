const fetchLessonDetails = (lessonId) => {
  if (lessonId) {
    fetch("./lessons/fetch_lesson.php?id=" + lessonId)
      .then((response) => {
        if (!response.ok) {
          throw new Error(
            "Network response was not ok: " + response.statusText
          );
        }
        return response.json();
      })
      .then((data) => {
        if (data.status === "success") {
          // populating the fields with the lesson details
          document.getElementById("editTitle").value = data.lesson.title;
          document.getElementById("editDescription").value =
            data.lesson.description;
          document.getElementById("editLink").value = data.lesson.link;
        } else {
          console.error("Error:", data.message);
          alert(data.message);
          clearFields(); // clearFields to reset the form in case of error
        }
      })
      .catch((error) => {
        console.error("Error fetching lesson details:", error);
        clearFields();
      });
  } else {
    clearFields(); // clear the fields if no lesson ID is selected
  }
}

// clearing input fields
const clearFields = () => {
  document.getElementById("editTitle").value = "";
  document.getElementById("editDescription").value = "";
  document.getElementById("editLink").value = "";
}
