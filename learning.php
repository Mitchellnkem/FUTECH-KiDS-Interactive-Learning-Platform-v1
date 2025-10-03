<?php include 'includes/header.php'; ?>

<div class="page-header">
    <div class="container">
        <h1>Learning Center</h1>
        <p>Explore fun educational content!</p>
    </div>
</div>

<div class="learning-content">
    <div class="container">
        <div class="subject-grid">
            <div class="subject-card">
                <h3>Mathematics</h3>
                <p>Learn numbers, addition, subtraction and more through fun activities!</p>
                <div class="topics">
                    <h4>Topics:</h4>
                    <ul>
                        <li>Counting Numbers</li>
                        <li>Basic Addition</li>
                        <li>Basic Subtraction</li>
                        <li>Shapes and Patterns</li>
                    </ul>
                </div>
                <a href="games.php?subject=math" class="btn btn-primary">Practice Math</a>
            </div>
            
            <div class="subject-card">
                <h3>Science</h3>
                <p>Discover the wonders of science with exciting experiments and facts!</p>
                <div class="topics">
                    <h4>Topics:</h4>
                    <ul>
                        <li>Animals and Habitats</li>
                        <li>Plants and Growth</li>
                        <li>Weather and Seasons</li>
                        <li>Simple Machines</li>
                    </ul>
                </div>
                <a href="games.php?subject=science" class="btn btn-primary">Explore Science</a>
            </div>
            
            <div class="subject-card">
                <h3>Language Arts</h3>
                <p>Improve your reading, writing and vocabulary skills!</p>
                <div class="topics">
                    <h4>Topics:</h4>
                    <ul>
                        <li>Alphabet and Phonics</li>
                        <li>Vocabulary Building</li>
                        <li>Reading Comprehension</li>
                        <li>Creative Writing</li>
                    </ul>
                </div>
                <a href="games.php?subject=language" class="btn btn-primary">Learn Language</a>
            </div>
        </div>
        
        <div class="featured-content">
            <h2>Featured Lesson: The Water Cycle</h2>
            <div class="lesson-content">
                <div class="lesson-image">
                    <div class="water-cycle-diagram">
                        <div class="cycle-step evaporation">Evaporation</div>
                        <div class="cycle-step condensation">Condensation</div>
                        <div class="cycle-step precipitation">Precipitation</div>
                        <div class="cycle-step collection">Collection</div>
                    </div>
                </div>
                <div class="lesson-text">
                    <p>Water on Earth is constantly moving in a cycle. The sun heats water in rivers, lakes, and oceans, turning it into vapor that rises into the air (evaporation).</p>
                    <p>As the vapor cools, it forms clouds (condensation). When clouds get too heavy, water falls back to Earth as rain, snow, or hail (precipitation).</p>
                    <p>The water collects in rivers, lakes, and oceans, and the cycle starts all over again!</p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>