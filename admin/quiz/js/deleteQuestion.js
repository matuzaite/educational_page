function deleteQuestion(questionId) {
    if (!questionId) {
        alert("Please select a question to delete.");
        return;
    }

    if (confirm("Are you sure you want to delete this question?")) {
        fetch('./quiz/delete_question.php', {  // adjust path if necessary
            method: 'DELETE',  //  DELETE for deletion
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ questionId: questionId })  // send the ID in the body
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok ' + response.statusText);
            }
            return response.json();
        })
        .then(data => {
            if (data.status === 'success') {
                alert('Question deleted successfully!');
                // optionally refresh the page or remove the question from the UI
                location.reload();  // Refresh the page 
            } else {
                alert('Error deleting question: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error deleting question:', error);
            alert('Error deleting question. Please try again later.');
        });
    }
}
