<?php

use Dotenv\Dotenv;
use NeuronAI\Agent;
use NeuronAI\Chat\Messages\UserMessage;
use NeuronAI\Providers\AIProviderInterface;
use NeuronAI\Providers\OpenAI\OpenAI;
use NeuronAI\SystemPrompt;

require "vendor/autoload.php"; 

$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->load();

class ReviewerAgent extends Agent {
    public function provider(): AIProviderInterface
    {
        return  new OpenAI(
            key: $_ENV['OPENAI_API_KEY'],
            model: $_ENV['OPENAI_MODEL'],
        );
    }

    public function instructions(): string
    {
        $prompt = "Review and rewrite the following article in clear, grammatically correct, and professional English. Improve readability, correct any errors, and ensure the tone remains neutral and coherent. Do not change the meaning of the text. Output only the corrected and polished version of the article.
        Make a summary of the errors you found";

        return (string) new SystemPrompt(
            background: [
                $prompt
            ]
        );
    }
}

$reviewerAgent = ReviewerAgent::make();

$articleMarkdownFile = './article-1.md';

try {
    $response = $reviewerAgent->chat(
        new UserMessage("This is the article: " . file_get_contents($articleMarkdownFile))
    );

    echo $response->getContent();

} catch (Exception $e) {
    echo 'Error: ' . $e->getMessage() . PHP_EOL;
    echo 'Error: Unable to communicate with the AI service. Please ensure Ollama is running.' . PHP_EOL;
}
