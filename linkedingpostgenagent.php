<?php

use Dotenv\Dotenv;
use NeuronAI\Agent;
use NeuronAI\Chat\Messages\UserMessage;
use NeuronAI\Providers\AIProviderInterface;
use NeuronAI\Providers\OpenAI\OpenAI;

require "vendor/autoload.php"; 

$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->load();

class LinkedinPostGeneratorAgent extends Agent {
    public function provider(): AIProviderInterface
    {
        return  new OpenAI(
            key: $_ENV['OPENAI_API_KEY'],
            model: $_ENV['OPENAI_MODEL'],
        );
    }

    public function instructions(): string
    {
        return "You are a Linkedin post creator.
        Your role is to analyse the text in input and create an amazing and engaging Linkedin post.
        Most important you return only the text, not the instruction";
    }
}

$agent = MyAgent::make();

$response = $agent->chat(new UserMessage("I want to invite you to  the Laraverl conference 2025 in Denver next July"));


echo $response->getContent();