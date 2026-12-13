
<?php
session_start();
require_once "config.php";

// Check if student is logged in
if (!isset($_SESSION['user_id'])) {
    die("Please log in first.");
}

$student_id = $_SESSION['user_id'];

if (isset($_GET['id'])) {
    $quiz_id = (int) $_GET['id'];

    $stmt = $conn->prepare(
        "SELECT * FROM quizzes WHERE id = ?"
    );
    $stmt->bind_param("i", $quiz_id);
    $stmt->execute();
    $quiz = $stmt->get_result()->fetch_assoc();

    if (!$quiz) {
        die("Quiz not found.");
    }

    $stmt = $conn->prepare(
        "SELECT * FROM quiz_questions WHERE quiz_id = ?"
    );
    $stmt->bind_param("i", $quiz_id);
    $stmt->execute();
    $questions = $stmt->get_result();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $score = 0;
        $total = $questions->num_rows;

        foreach ($questions as $question) {
            $answer = $_POST['answer'][$question['id']] ?? '';

            if (strtoupper($answer) === $question['correct_answer']) {
                $score++;
            }
        }

        $save = $conn->prepare(
            "INSERT INTO quiz_results
            (student_id, quiz_id, score, total_questions)
            VALUES (?, ?, ?, ?)"
        );
        $save->bind_param(
            "iiii", $student_id, $quiz_id, $score, $total
        );
        $save->execute();

        echo "<h2>Quiz Completed!</h2>";
        echo "<h3>Your Score: $score / $total</h3>";
        echo '<a href="quiz.php">Back to Quizzes</a>';
        exit;
    }
    ?>

    <h1><?php echo htmlspecialchars($quiz['title']); ?></h1>
    <p><?php echo htmlspecialchars($quiz['description']); ?></p>

    <form method="POST">
        <?php foreach ($questions as $question): ?>
            <h3>
                <?php echo htmlspecialchars($question['question']); ?>
            </h3>

            <?php foreach (['A','B','C','D'] as $letter): ?>
                <label>
                    <input type="radio"
                        name="answer[<?php echo $question['id']; ?>]"
                        value="<?php echo $letter; ?>" required>
                    <?php echo htmlspecialchars(
                        $question['option_' . strtolower($letter)]
                    ); ?>
                </label>
                <br>
            <?php endforeach; ?>
        <?php endforeach; ?>

        <br>
        <button type="submit">Submit Quiz</button>
    </form>

    <?php
    exit;
}

$result = $conn->query("SELECT * FROM quizzes ORDER BY id DESC");
?>

<h1>PeerTutor - Available Quizzes</h1>

<?php while ($quiz = $result->fetch_assoc()): ?>
    <div>
        <h3><?php echo htmlspecialchars($quiz['title']); ?></h3>
        <p><?php echo htmlspecialchars($quiz['description']); ?></p>
        <a href="quiz.php?id=<?php echo $quiz['id']; ?>">
            Take Quiz
        </a>
    </div>
<?php endwhile; ?>
