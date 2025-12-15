const fetchQuestionDetails = (questionId) => {
fetch('./quiz/fetch_question.php?id=' + questionId)
  .then(response => {
    if (!response.ok) {
      throw new Error('Network response was not ok: ' + response.statusText);
    }
    return response.json();
  })
  .then(data => {
    if (data.status === 'success') {
      document.getElementById('editQuestionId').value = data.question.id;
      document.getElementById('editQuestionText').value = data.question.questionText;
      document.getElementById('editOptionA').value = data.question.optionA;
      document.getElementById('editOptionB').value = data.question.optionB;
      document.getElementById('editOptionC').value = data.question.optionC;
      document.getElementById('editOptionD').value = data.question.optionD;
      document.getElementById('editCorrectAnswer').value = data.question.correctAnswer;
    } else {
      console.error('Error:', data.message);
      alert(data.message);
    }
  })
  .catch(error => {
    console.error('Error fetching question details:', error);
    clearFields(); 
  });
}
