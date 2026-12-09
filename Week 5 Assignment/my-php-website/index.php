
<?php

// 1. Set the page title
$title = "Student Grade Calculator";

// 2. Include the shared header
include "header.php";


// 3. Create an array of students and their scores
$students = [
    ["name" => "Ali", "score" => 85],
    ["name" => "Sara", "score" => 92],
    ["name" => "Ahmed", "score" => 67],
    ["name" => "Ayesha", "score" => 78],
    ["name" => "Usman", "score" => 95],
    ["name" => "Fatima", "score" => 56]
];


// 4. Create a function to calculate grades
function calculateGrade($score) {

    if ($score >= 90) {
        return "A";
    } elseif ($score >= 80) {
        return "B";
    } elseif ($score >= 70) {
        return "C";
    } elseif ($score >= 60) {
        return "D";
    } else {
        return "F";
    }

}


// 5. Create a variable to store the total score
$totalScore = 0;

?>

<main class="grade-card">

    <div class="page-heading">
        <p class="eyebrow">ACADEMIC PERFORMANCE</p>

        <h1>Student Grade Report</h1>

        <p class="description">
            View student scores, grades and overall class performance.
        </p>
    </div>


    <div class="table-wrapper">

        <table>

            <thead>
                <tr>
                    <th>#</th>
                    <th>Student Name</th>
                    <th>Score</th>
                    <th>Grade</th>
                    <th>Result</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($students as $index => $student): ?>

                    <?php
                    // Calculate the grade for this student
                    $grade = calculateGrade($student["score"]);

                    // Add the score to the total
                    $totalScore += $student["score"];
                    ?>

                    <tr>

                        <td><?= $index + 1 ?></td>

                        <td class="student-name">
                            <?= htmlspecialchars($student["name"]) ?>
                        </td>

                        <td><?= $student["score"] ?> / 100</td>

                        <td>
                            <span class="grade-badge grade-<?= strtolower($grade) ?>">
                                <?= $grade ?>
                            </span>
                        </td>

                        <td>
                            <?php if ($student["score"] >= 60): ?>
                                <span class="pass">Pass</span>
                            <?php else: ?>
                                <span class="fail">Fail</span>
                            <?php endif; ?>
                        </td>

                    </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

    </div>


    <?php

    // 6. Calculate the class average
    $classAverage = $totalScore / count($students);

    ?>

    <section class="average-section">

        <div>
            <p class="average-label">CLASS AVERAGE</p>

            <h2>
                <?= number_format($classAverage, 2) ?>
                <span>/ 100</span>
            </h2>
        </div>

        <div class="student-count">
            <span class="count-number"><?= count($students) ?></span>
            <span class="count-label">Total Students</span>
        </div>

    </section>

</main>

<?php

// 7. Include the shared footer
include "footer.php";

?>
