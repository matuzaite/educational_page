document.addEventListener("DOMContentLoaded", () => {
    const quizList = document.querySelectorAll(".quiz-question");

    // Highlight selected options
    quizList.forEach((question) => {
        const options = question.querySelectorAll(".option-label");

        options.forEach((option) => {
            option.addEventListener("click", () => {
                // Remove selected state from all options in this question
                options.forEach((opt) => opt.classList.remove("selected"));

                // Add selected state to the clicked option
                option.classList.add("selected");
            });
        });
    });

    // Handle quiz submission
    const submitButton = document.getElementById("submitQuiz");
    submitButton.addEventListener("click", () => {
        let correctCount = 0;
        const totalQuestions = quizList.length;

        quizList.forEach((question, index) => {
            const options = question.querySelectorAll(".option-label");
            const selectedOption = question.querySelector(".option-label.selected");
            const correctAnswer = question.dataset.correct;

            options.forEach((option) => {
                const input = option.querySelector("input");

                // Highlight all options
                if (input.value === correctAnswer) {
                    option.classList.add("correct"); // Green for correct answer
                } else if (option === selectedOption) {
                    option.classList.add("wrong"); // Red for the selected incorrect answer
                }
            });

            if (selectedOption) {
                const input = selectedOption.querySelector("input");
                if (input.value === correctAnswer) {
                    correctCount++;
                }
            }
        });

        // Display overall result
        const resultDiv = document.getElementById("result");
        resultDiv.textContent = `You scored ${correctCount} out of ${totalQuestions}.`;
        resultDiv.style.display = "block";
    });
});
