<?php 
require_once 'includes/db.php';
include 'includes/header.php'; 

// Fetch all active questions with their options
try {
    $stmt = $pdo->query("SELECT * FROM questions WHERE is_active = 1 ORDER BY question_order ASC");
    $questions = $stmt->fetchAll();
    
    $quiz_data = [];
    foreach ($questions as $q) {
        $opt_stmt = $pdo->prepare("SELECT * FROM options WHERE question_id = ? ORDER BY option_order ASC");
        $opt_stmt->execute([$q['id']]);
        $options = $opt_stmt->fetchAll();
        
        $quiz_data[] = [
            'question' => $q,
            'options' => $options
        ];
    }
} catch (Exception $e) {
    echo "<div style='padding:100px; text-align:center;'><h3>Database not found. Please run the SQL setup first in phpMyAdmin.</h3></div>";
    include 'includes/footer.php';
    exit;
}

if (empty($quiz_data)) {
    echo "<div style='padding:100px; text-align:center;'><h3>No questions found in the database.</h3></div>";
    include 'includes/footer.php';
    exit;
}
?>

<main style="padding-top: 140px; min-height: 100vh; padding-bottom: 80px;">
    <div class="quiz-container" style="max-width: 700px; margin: 0 auto;">
        <div class="glass reveal active" style="padding: 50px; border-radius: 30px;">
            <div class="progress-container" style="margin-bottom: 50px; background: rgba(255,255,255,0.03); height: 8px; border-radius: 10px; overflow: hidden;">
                <div class="progress-bar" style="height: 100%; background: linear-gradient(to right, var(--secondary), var(--primary)); width: 0%; transition: width 0.6s cubic-bezier(0.23, 1, 0.32, 1); box-shadow: 0 0 15px var(--secondary);"></div>
            </div>

            <form id="quizForm" action="result.php" method="POST">
                <?php foreach ($quiz_data as $index => $data): ?>
                    <div class="question-card <?php echo $index === 0 ? 'active' : ''; ?>" id="q-<?php echo $index; ?>">
                        <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 25px;">
                            <span style="background: rgba(6, 182, 212, 0.1); color: var(--secondary); padding: 5px 15px; border-radius: 100px; font-size: 0.8rem; font-weight: 700; border: 1px solid rgba(6, 182, 212, 0.2);">
                                Question <?php echo $index + 1; ?>/<?php echo count($quiz_data); ?>
                            </span>
                        </div>
                        
                        <h2 style="font-size: 2.2rem; line-height: 1.3; margin-bottom: 40px; font-weight: 800;">
                            <?php echo htmlspecialchars($data['question']['question_text']); ?>
                        </h2>
                        
                        <div class="options-grid">
                            <?php foreach ($data['options'] as $option_index => $option): ?>
                                <label class="option-btn" style="position: relative; transition: all 0.3s ease;">
                                    <input type="radio" name="q<?php echo $data['question']['id']; ?>" value="<?php echo $option['id']; ?>" style="display: none;" required>
                                    <div style="display: flex; align-items: center; gap: 20px;">
                                        <div class="opt-indicator" style="width: 24px; height: 24px; border: 2px solid var(--glass-border); border-radius: 50%; flex-shrink: 0; display: flex; align-items: center; justify-content: center;"></div>
                                        <span style="font-size: 1.1rem;"><?php echo htmlspecialchars($option['option_text']); ?></span>
                                    </div>
                                </label>
                            <?php endforeach; ?>
                        </div>

                        <div style="margin-top: 50px; display: flex; justify-content: space-between; align-items: center;">
                            <?php if ($index > 0): ?>
                                <button type="button" class="btn btn-outline prev-btn" style="padding: 12px 25px;">
                                    <i class="fas fa-arrow-left"></i> Previous
                                </button>
                            <?php else: ?>
                                <div></div>
                            <?php endif; ?>

                            <?php if ($index < count($quiz_data) - 1): ?>
                                <button type="button" class="btn btn-primary next-btn" style="padding: 15px 35px;">
                                    Next Question <i class="fas fa-arrow-right"></i>
                                </button>
                            <?php else: ?>
                                <button type="submit" class="btn btn-primary" style="padding: 15px 40px; background: linear-gradient(135deg, var(--secondary), var(--primary));">
                                    Analyze My Results <i class="fas fa-magic"></i>
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </form>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
