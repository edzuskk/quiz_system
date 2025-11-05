<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Test;
use App\Models\Question;
use App\Models\Answer;

class TestSeeder extends Seeder
{
    public function run(): void
    {
        // NBA Quiz
        $nbaTest = Test::create([
            'title' => 'NBA Knowledge',
            'description' => 'Test your knowledge about NBA history, players, and records.'
        ]);

        $nbaQuestions = [
            ['q' => 'Who holds the NBA record for most points scored in a single game?', 'a' => 'Wilt Chamberlain', 'wrong' => ['Michael Jordan', 'Kobe Bryant', 'LeBron James']],
            ['q' => 'Which team has won the most NBA championships?', 'a' => 'Boston Celtics', 'wrong' => ['Los Angeles Lakers', 'Chicago Bulls', 'Golden State Warriors']],
            ['q' => 'Who is the NBA\'s all-time leading scorer?', 'a' => 'LeBron James', 'wrong' => ['Kareem Abdul-Jabbar', 'Karl Malone', 'Michael Jordan']],
            ['q' => 'What year was the NBA founded?', 'a' => '1946', 'wrong' => ['1956', '1936', '1966']],
            ['q' => 'Which player has won the most NBA MVP awards?', 'a' => 'Kareem Abdul-Jabbar', 'wrong' => ['Michael Jordan', 'Bill Russell', 'LeBron James']],
            ['q' => 'What team drafted Kobe Bryant?', 'a' => 'Charlotte Hornets', 'wrong' => ['Los Angeles Lakers', 'Boston Celtics', 'Chicago Bulls']],
            ['q' => 'How many championships did Michael Jordan win with the Bulls?', 'a' => '6', 'wrong' => ['5', '7', '4']],
            ['q' => 'What number did Michael Jordan wear?', 'a' => '23', 'wrong' => ['24', '32', '45']],
            ['q' => 'Which team won the first NBA championship?', 'a' => 'Philadelphia Warriors', 'wrong' => ['Boston Celtics', 'Minneapolis Lakers', 'New York Knicks']],
            ['q' => 'Who invented basketball?', 'a' => 'James Naismith', 'wrong' => ['William Morgan', 'John Wooden', 'Red Auerbach']],
            ['q' => 'What is the diameter of a basketball hoop in inches?', 'a' => '18', 'wrong' => ['16', '20', '22']],
            ['q' => 'How high is a basketball hoop in feet?', 'a' => '10', 'wrong' => ['9', '11', '12']],
            ['q' => 'Which team has the longest playoff streak in NBA history?', 'a' => 'San Antonio Spurs', 'wrong' => ['Boston Celtics', 'Los Angeles Lakers', 'Chicago Bulls']],
            ['q' => 'Who was the first player to score 100 points in a single NBA game?', 'a' => 'Wilt Chamberlain', 'wrong' => ['Bill Russell', 'Jerry West', 'Oscar Robertson']],
            ['q' => 'What year did the three-point line debut in the NBA?', 'a' => '1979', 'wrong' => ['1969', '1989', '1999']],
        ];

        foreach ($nbaQuestions as $q) {
            $question = $nbaTest->questions()->create(['text' => $q['q']]);
            $answers = array_map(function($text) {
                return ['text' => $text, 'is_correct' => false];
            }, $q['wrong']);
            $answers[] = ['text' => $q['a'], 'is_correct' => true];
            shuffle($answers);
            $question->answers()->createMany($answers);
        }

        // Football Quiz
        $footballTest = Test::create([
            'title' => 'Football (Soccer) Trivia',
            'description' => 'Test your knowledge about the beautiful game.'
        ]);

        $footballQuestions = [
            ['q' => 'Which country has won the most FIFA World Cups?', 'a' => 'Brazil', 'wrong' => ['Germany', 'Italy', 'Argentina']],
            ['q' => 'Who has scored the most goals in World Cup history?', 'a' => 'Miroslav Klose', 'wrong' => ['Pele', 'Ronaldo', 'Messi']],
            ['q' => 'Which club has won the most Champions League titles?', 'a' => 'Real Madrid', 'wrong' => ['AC Milan', 'Bayern Munich', 'Liverpool']],
            ['q' => 'Who has won the most Ballon d\'Or awards?', 'a' => 'Lionel Messi', 'wrong' => ['Cristiano Ronaldo', 'Michel Platini', 'Johan Cruyff']],
            ['q' => 'What year was FIFA founded?', 'a' => '1904', 'wrong' => ['1900', '1910', '1896']],
            ['q' => 'What is the standard duration of a football match?', 'a' => '90 minutes', 'wrong' => ['80 minutes', '85 minutes', '95 minutes']],
            ['q' => 'Which country won the first World Cup?', 'a' => 'Uruguay', 'wrong' => ['Brazil', 'Argentina', 'Italy']],
            ['q' => 'What is the maximum number of players a team can have on the field?', 'a' => '11', 'wrong' => ['10', '12', '9']],
            ['q' => 'Which English club is known as "The Red Devils"?', 'a' => 'Manchester United', 'wrong' => ['Liverpool', 'Arsenal', 'Chelsea']],
            ['q' => 'Who is known as "The Special One"?', 'a' => 'Jose Mourinho', 'wrong' => ['Pep Guardiola', 'Sir Alex Ferguson', 'Arsene Wenger']],
            ['q' => 'Which club has won the most English Premier League titles?', 'a' => 'Manchester United', 'wrong' => ['Liverpool', 'Arsenal', 'Chelsea']],
            ['q' => 'What color card is shown in football to indicate a direct dismissal?', 'a' => 'Red', 'wrong' => ['Yellow', 'Blue', 'Black']],
            ['q' => 'In which country was football invented?', 'a' => 'England', 'wrong' => ['Brazil', 'Spain', 'Germany']],
            ['q' => 'What is the nickname of Barcelona FC?', 'a' => 'Blaugrana', 'wrong' => ['Los Blancos', 'Red Devils', 'The Blues']],
            ['q' => 'How many players are allowed on a team\'s substitute bench in the Premier League?', 'a' => '9', 'wrong' => ['7', '5', '11']],
        ];

        foreach ($footballQuestions as $q) {
            $question = $footballTest->questions()->create(['text' => $q['q']]);
            $answers = array_map(function($text) {
                return ['text' => $text, 'is_correct' => false];
            }, $q['wrong']);
            $answers[] = ['text' => $q['a'], 'is_correct' => true];
            shuffle($answers);
            $question->answers()->createMany($answers);
        }

        // Math Quiz
        $mathTest = Test::create([
            'title' => 'Mathematics Challenge',
            'description' => 'Test your mathematical skills with these problems.'
        ]);

        $mathQuestions = [
            ['q' => 'What is the square root of 144?', 'a' => '12', 'wrong' => ['10', '14', '16']],
            ['q' => 'What is the value of π (pi) to two decimal places?', 'a' => '3.14', 'wrong' => ['3.16', '3.12', '3.18']],
            ['q' => 'What is 15% of 200?', 'a' => '30', 'wrong' => ['25', '35', '40']],
            ['q' => 'What is the next number in the sequence: 2, 4, 8, 16, ...?', 'a' => '32', 'wrong' => ['24', '28', '30']],
            ['q' => 'What is the area of a circle with radius 5 units?', 'a' => '78.54', 'wrong' => ['75.36', '80.14', '77.14']],
            ['q' => 'What is the sum of angles in a triangle?', 'a' => '180°', 'wrong' => ['190°', '170°', '360°']],
            ['q' => 'What is 7 × 8?', 'a' => '56', 'wrong' => ['54', '58', '62']],
            ['q' => 'What is the result of 3² + 4²?', 'a' => '25', 'wrong' => ['24', '26', '49']],
            ['q' => 'What is the probability of rolling a 6 on a fair die?', 'a' => '1/6', 'wrong' => ['1/5', '1/4', '1/3']],
            ['q' => 'What is 20% written as a decimal?', 'a' => '0.2', 'wrong' => ['0.02', '2.0', '0.25']],
            ['q' => 'What is the value of x in: 2x + 5 = 15?', 'a' => '5', 'wrong' => ['4', '6', '7']],
            ['q' => 'What is the perimeter of a square with sides of length 8?', 'a' => '32', 'wrong' => ['24', '36', '64']],
            ['q' => 'What is the sum of the first 10 natural numbers?', 'a' => '55', 'wrong' => ['45', '50', '60']],
            ['q' => 'What is 1000 ÷ 25?', 'a' => '40', 'wrong' => ['35', '45', '50']],
            ['q' => 'What is the value of 5!?', 'a' => '120', 'wrong' => ['100', '140', '60']],
        ];

        foreach ($mathQuestions as $q) {
            $question = $mathTest->questions()->create(['text' => $q['q']]);
            $answers = array_map(function($text) {
                return ['text' => $text, 'is_correct' => false];
            }, $q['wrong']);
            $answers[] = ['text' => $q['a'], 'is_correct' => true];
            shuffle($answers);
            $question->answers()->createMany($answers);
        }

        // History Quiz
        $historyTest = Test::create([
            'title' => 'World History',
            'description' => 'Test your knowledge of important historical events and figures.'
        ]);

        $historyQuestions = [
            ['q' => 'In which year did World War II end?', 'a' => '1945', 'wrong' => ['1944', '1946', '1943']],
            ['q' => 'Who was the first President of the United States?', 'a' => 'George Washington', 'wrong' => ['Thomas Jefferson', 'John Adams', 'Benjamin Franklin']],
            ['q' => 'Which empire was ruled by Julius Caesar?', 'a' => 'Roman Empire', 'wrong' => ['Greek Empire', 'Persian Empire', 'Ottoman Empire']],
            ['q' => 'In which year did the Berlin Wall fall?', 'a' => '1989', 'wrong' => ['1988', '1990', '1991']],
            ['q' => 'Who painted the Mona Lisa?', 'a' => 'Leonardo da Vinci', 'wrong' => ['Michelangelo', 'Raphael', 'Donatello']],
            ['q' => 'What was the name of the first successful English colony in America?', 'a' => 'Jamestown', 'wrong' => ['Plymouth', 'Roanoke', 'Massachusetts Bay']],
            ['q' => 'Who was the first Emperor of China?', 'a' => 'Qin Shi Huang', 'wrong' => ['Han Wudi', 'Sun Yat-sen', 'Kublai Khan']],
            ['q' => 'Which civilization built the pyramids?', 'a' => 'Ancient Egyptians', 'wrong' => ['Romans', 'Greeks', 'Mayans']],
            ['q' => 'In which year did Christopher Columbus first reach the Americas?', 'a' => '1492', 'wrong' => ['1482', '1502', '1512']],
            ['q' => 'Who was the first woman to win a Nobel Prize?', 'a' => 'Marie Curie', 'wrong' => ['Mother Teresa', 'Jane Addams', 'Pearl Buck']],
            ['q' => 'Which country was the first to reach the South Pole?', 'a' => 'Norway', 'wrong' => ['United States', 'United Kingdom', 'Russia']],
            ['q' => 'Who wrote "The Art of War"?', 'a' => 'Sun Tzu', 'wrong' => ['Confucius', 'Lao Tzu', 'Buddha']],
            ['q' => 'What year did the Titanic sink?', 'a' => '1912', 'wrong' => ['1911', '1913', '1910']],
            ['q' => 'Which king signed the Magna Carta?', 'a' => 'King John', 'wrong' => ['King Henry VIII', 'King Richard I', 'King Edward I']],
            ['q' => 'Who was the first man to walk on the moon?', 'a' => 'Neil Armstrong', 'wrong' => ['Buzz Aldrin', 'Yuri Gagarin', 'John Glenn']],
        ];

        foreach ($historyQuestions as $q) {
            $question = $historyTest->questions()->create(['text' => $q['q']]);
            $answers = array_map(function($text) {
                return ['text' => $text, 'is_correct' => false];
            }, $q['wrong']);
            $answers[] = ['text' => $q['a'], 'is_correct' => true];
            shuffle($answers);
            $question->answers()->createMany($answers);
        }

        // Science Quiz
        $scienceTest = Test::create([
            'title' => 'Science and Technology',
            'description' => 'Test your knowledge of scientific concepts and discoveries.'
        ]);

        $scienceQuestions = [
            ['q' => 'What is the chemical symbol for gold?', 'a' => 'Au', 'wrong' => ['Ag', 'Fe', 'Cu']],
            ['q' => 'What is the speed of light in meters per second?', 'a' => '299,792,458', 'wrong' => ['300,000,000', '299,000,000', '310,000,000']],
            ['q' => 'What is the hardest natural substance on Earth?', 'a' => 'Diamond', 'wrong' => ['Titanium', 'Platinum', 'Iron']],
            ['q' => 'What is the largest organ in the human body?', 'a' => 'Skin', 'wrong' => ['Liver', 'Brain', 'Heart']],
            ['q' => 'Which planet is known as the Red Planet?', 'a' => 'Mars', 'wrong' => ['Venus', 'Jupiter', 'Mercury']],
            ['q' => 'What is the atomic number of Carbon?', 'a' => '6', 'wrong' => ['8', '12', '14']],
            ['q' => 'What is the name of the process by which plants make their own food?', 'a' => 'Photosynthesis', 'wrong' => ['Respiration', 'Transpiration', 'Germination']],
            ['q' => 'What is the smallest unit of matter?', 'a' => 'Atom', 'wrong' => ['Molecule', 'Cell', 'Electron']],
            ['q' => 'What is the main component of the Sun?', 'a' => 'Hydrogen', 'wrong' => ['Helium', 'Nitrogen', 'Oxygen']],
            ['q' => 'What is the normal pH level of human blood?', 'a' => '7.4', 'wrong' => ['7.0', '7.2', '7.6']],
            ['q' => 'Which element has the chemical symbol Fe?', 'a' => 'Iron', 'wrong' => ['Fluorine', 'Francium', 'Fermium']],
            ['q' => 'What is the largest planet in our solar system?', 'a' => 'Jupiter', 'wrong' => ['Saturn', 'Uranus', 'Neptune']],
            ['q' => 'What is the name of the force that keeps planets in orbit around the Sun?', 'a' => 'Gravity', 'wrong' => ['Magnetism', 'Friction', 'Nuclear Force']],
            ['q' => 'What type of energy does an unlit match have?', 'a' => 'Chemical Energy', 'wrong' => ['Kinetic Energy', 'Thermal Energy', 'Nuclear Energy']],
            ['q' => 'What is the process by which liquid becomes vapor?', 'a' => 'Evaporation', 'wrong' => ['Condensation', 'Sublimation', 'Freezing']],
        ];

        foreach ($scienceQuestions as $q) {
            $question = $scienceTest->questions()->create(['text' => $q['q']]);
            $answers = array_map(function($text) {
                return ['text' => $text, 'is_correct' => false];
            }, $q['wrong']);
            $answers[] = ['text' => $q['a'], 'is_correct' => true];
            shuffle($answers);
            $question->answers()->createMany($answers);
        }
    }
}
