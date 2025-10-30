<?php

    if ($_SERVER['REQUEST_METHOD'] === 'post') {

        $total_questions = intval($_post['text_total_questions']) ?? 10;

        prepare_game($total_questions);

        header('location: index.php?route=game');
        exit;
    }

function prepare_game($total_questions)
{
    global $princesas;

    $ids = [];
    while (count($ids) < $total_questions) {
        $id = rand(0, count($princesas) - 1);
        if (!in_array($id, $ids)) {
            $ids[] = $id;
        }
    }

    $questions = [];
    foreach($ids as $id) {

        $answers = [];
        $answers[] = $id;
        while(count($answers) < 3){
            $tmp = rand(0, count($princesas) - 1);
            if(!in_array($tmp, $answers)) {
                $answers[] = $tmp;
            }
        }

        shuffle($answers);

        $questions[] = [
            'question' => $princesas[$id][0],
            'correct_answer' => $id, 
            'answers' => $answers 
        ];
    }

$_session['questions'] = $questions;

$_session['game'] = [
    'total_questions' => $total_questions,
    'current_question' => 0, 
    'correct_answers' => 0,
    'incorrect_answers' => 0, 
];
}

?>

<div class="container">

     <div class="row">
       
        <h1>quiz das princesas</h1>
        <hr>

        <form action="index.php?route=start" method="post">

            <h3><label for="text_total_questions" class="form-label"> numero de questoes:</label>
             <input type="number" class="form-control" id="text_total_questions" name="text_total_questions" value="10" min="1" max="20"> </h3>

             <div>
                <button type="submit" class="btn">iniciar</button>
             </div>
        </form>
     </div>

</div>
