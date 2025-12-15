const deleteLesson = () => {
    const lessonSelect = document.getElementById('lessonSelect');
    const lessonId = lessonSelect.value;

    if (!lessonId) {
        alert('Please select a lesson to delete.');
        return;
    }

    const confirmation = confirm('Are you sure you want to delete this lesson?');

    if (confirmation) {
        fetch('./lessons/delete_lesson.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: new URLSearchParams({
                lessonId: lessonId // sending the selected lesson ID
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                alert(data.message);
                lessonSelect.remove(lessonSelect.selectedIndex); 
                // remove the deleted lesson from the select element
                clearLessonFields(); // Clear fields after deletion
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred while deleting the lesson.');
        });
    }
}

const clearLessonFields = () => {
    document.getElementById('editTitle').value = '';
    document.getElementById('editDescription').value = '';
    document.getElementById('editLink').value = '';
}
