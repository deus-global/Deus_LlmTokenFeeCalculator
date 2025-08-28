<?php

$currentWorkingDirectory = getcwd();
$_SERVER['DOCUMENT_ROOT'] = $currentWorkingDirectory;

require_once($_SERVER['DOCUMENT_ROOT'] . '/Deus_LlmTokenFeeCalculator/v1/Admin/Service/Deus_LlmTokenFeeCalculator_Service.php');

use Deus_LlmTokenFeeCalculator\V1\Admin\Service\Deus_LlmTokenFeeCalculator_Service;

echo "=== LLM Token Fee Calculator Usage Examples ===\n\n";

// Example 1: Basic Single Model Calculation
echo "Example 1: Basic Single Model Calculation\n";
echo "=========================================\n";

$calculator = new Deus_LlmTokenFeeCalculator_Service();

$basicCalculation = $calculator
    ->setModelName('gpt-5-mini')
    ->setInputTokenCount(2000)
    ->setOutputTokenCount(1000)
    ->setEstimatedPromptCacheHitRate(0.1)
    ->setConversationRoundCount(1)
    ->setUserCount(1)
    ->calculateTokenFeeCost();

echo "Model: " . $basicCalculation['model_name'] . "\n";
echo "Input Tokens: " . number_format($basicCalculation['input_token_count']) . "\n";
echo "Output Tokens: " . number_format($basicCalculation['output_token_count']) . "\n";
echo "Cache Hit Rate: " . ($basicCalculation['estimated_prompt_cache_hit_rate'] * 100) . "%\n";
echo "Regular Input Tokens: " . number_format($basicCalculation['regular_input_tokens']) . "\n";
echo "Cached Input Tokens: " . number_format($basicCalculation['cached_input_tokens']) . "\n";
echo "Total Cost: $" . $basicCalculation['cost_breakdown']['total_cost_for_all_users'] . "\n\n";

// Example 2: Enterprise Scale Multi-User Calculation
echo "Example 2: Enterprise Scale Multi-User Calculation\n";
echo "==================================================\n";

$enterpriseCalculation = $calculator
    ->resetCalculationParameters()
    ->setModelName('gpt-5')
    ->setInputTokenCount(5000)
    ->setOutputTokenCount(3000)
    ->setEstimatedPromptCacheHitRate(0.3)
    ->setConversationRoundCount(20)
    ->setUserCount(500)
    ->calculateTokenFeeCost();

echo "Enterprise Scenario:\n";
echo "  Model: " . $enterpriseCalculation['model_name'] . "\n";
echo "  Users: " . number_format($enterpriseCalculation['user_count']) . "\n";
echo "  Conversations per User: " . number_format($enterpriseCalculation['conversation_round_count']) . "\n";
echo "  Input Tokens per Conversation: " . number_format($enterpriseCalculation['input_token_count']) . "\n";
echo "  Output Tokens per Conversation: " . number_format($enterpriseCalculation['output_token_count']) . "\n";
echo "  Cache Hit Rate: " . ($enterpriseCalculation['estimated_prompt_cache_hit_rate'] * 100) . "%\n";
echo "  Cost per Conversation: $" . $enterpriseCalculation['cost_breakdown']['cost_per_conversation'] . "\n";
echo "  Total Enterprise Cost: $" . number_format($enterpriseCalculation['cost_breakdown']['total_cost_for_all_users'], 2) . "\n\n";

// Example 3: Multiple Model Comparison
echo "Example 3: Multiple Model Comparison\n";
echo "====================================\n";

$comparisonResults = $calculator
    ->resetCalculationParameters()
    ->setInputTokenCount(10000)
    ->setOutputTokenCount(5000)
    ->setEstimatedPromptCacheHitRate(0.25)
    ->setConversationRoundCount(10)
    ->setUserCount(100)
    ->calculateMultipleModelComparison(['gpt-5', 'gpt-5-mini', 'gpt-5-nano']);

echo "Comparison Parameters:\n";
echo "  Input Tokens: " . number_format($comparisonResults['comparison_parameters']['input_token_count']) . "\n";
echo "  Output Tokens: " . number_format($comparisonResults['comparison_parameters']['output_token_count']) . "\n";
echo "  Cache Hit Rate: " . ($comparisonResults['comparison_parameters']['estimated_prompt_cache_hit_rate'] * 100) . "%\n";
echo "  Conversations per User: " . number_format($comparisonResults['comparison_parameters']['conversation_round_count']) . "\n";
echo "  Total Users: " . number_format($comparisonResults['comparison_parameters']['user_count']) . "\n\n";

echo "Model Cost Comparison:\n";
$modelCosts = [];
foreach ($comparisonResults['model_comparison_results'] as $modelName => $result) {
    if (isset($result['cost_breakdown'])) {
        $totalCost = $result['cost_breakdown']['total_cost_for_all_users'];
        $modelCosts[$modelName] = $totalCost;
        echo "  $modelName: $" . number_format($totalCost, 2) . "\n";
    }
}

// Find most economical model
if (!empty($modelCosts)) {
    $mostEconomical = array_keys($modelCosts, min($modelCosts))[0];
    $mostExpensive = array_keys($modelCosts, max($modelCosts))[0];
    $savings = $modelCosts[$mostExpensive] - $modelCosts[$mostEconomical];
    
    echo "\nCost Analysis:\n";
    echo "  Most Economical: $mostEconomical ($" . number_format($modelCosts[$mostEconomical], 2) . ")\n";
    echo "  Most Expensive: $mostExpensive ($" . number_format($modelCosts[$mostExpensive], 2) . ")\n";
    echo "  Potential Savings: $" . number_format($savings, 2) . " (" . round(($savings / $modelCosts[$mostExpensive]) * 100, 1) . "%)\n\n";
}

// Example 4: High Cache Hit Rate Scenario
echo "Example 4: High Cache Hit Rate Scenario (Chatbot with System Prompts)\n";
echo "=====================================================================\n";

$highCacheCalculation = $calculator
    ->resetCalculationParameters()
    ->setModelName('gpt-5-mini')
    ->setInputTokenCount(8000)
    ->setOutputTokenCount(2000)
    ->setEstimatedPromptCacheHitRate(0.7)
    ->setConversationRoundCount(50)
    ->setUserCount(200)
    ->calculateTokenFeeCost();

echo "Chatbot Scenario (with system prompts):\n";
echo "  Model: " . $highCacheCalculation['model_name'] . "\n";
echo "  Input Tokens per Conversation: " . number_format($highCacheCalculation['input_token_count']) . "\n";
echo "  Output Tokens per Conversation: " . number_format($highCacheCalculation['output_token_count']) . "\n";
echo "  Cache Hit Rate: " . ($highCacheCalculation['estimated_prompt_cache_hit_rate'] * 100) . "% (high due to reused system prompts)\n";
echo "  Cached Tokens per Conversation: " . number_format($highCacheCalculation['cached_input_tokens']) . "\n";
echo "  Regular Tokens per Conversation: " . number_format($highCacheCalculation['regular_input_tokens']) . "\n";
echo "  Users: " . number_format($highCacheCalculation['user_count']) . "\n";
echo "  Conversations per User: " . number_format($highCacheCalculation['conversation_round_count']) . "\n";

$regularInputCost = $highCacheCalculation['cost_breakdown']['regular_input_cost'];
$cachedInputCost = $highCacheCalculation['cost_breakdown']['cached_input_cost'];
$outputCost = $highCacheCalculation['cost_breakdown']['output_cost'];

echo "\nCost Breakdown per Conversation:\n";
echo "  Regular Input Cost: $" . $regularInputCost . "\n";
echo "  Cached Input Cost: $" . $cachedInputCost . " (90% savings on cached tokens)\n";
echo "  Output Cost: $" . $outputCost . "\n";
echo "  Total per Conversation: $" . $highCacheCalculation['cost_breakdown']['cost_per_conversation'] . "\n";
echo "  Total for All Users: $" . number_format($highCacheCalculation['cost_breakdown']['total_cost_for_all_users'], 2) . "\n\n";

// Example 5: Accessing Available Models and Pricing Data
echo "Example 5: Available Models and Pricing Information\n";
echo "===================================================\n";

$availableModels = $calculator->getAvailableModels();
$pricingData = $calculator->getPricingData();

echo "Available Models:\n";
foreach ($availableModels as $model) {
    echo "  - $model\n";
}

echo "\nDetailed Pricing Information:\n";
foreach ($pricingData as $modelName => $pricing) {
    echo "  $modelName ({$pricing['vendor']} {$pricing['model']}):\n";
    echo "    Input Tokens: $" . $pricing['input_token_price'] . " / 1M tokens\n";
    echo "    Cached Input: $" . $pricing['cached_input_token_price'] . " / 1M tokens\n";
    echo "    Output Tokens: $" . $pricing['output_token_price'] . " / 1M tokens\n";
    echo "    Cache Savings: " . round(((1 - ($pricing['cached_input_token_price'] / $pricing['input_token_price'])) * 100), 1) . "%\n\n";
}

// Example 6: Using Custom Pricing Table
echo "Example 6: Custom Pricing Table (Programmatic)\n";
echo "==============================================\n";

echo "Demonstrating custom pricing table functionality:\n";
echo "\n// Create calculator with custom pricing table path\n";
echo '$customCalculator = new Deus_LlmTokenFeeCalculator_Service("/path/to/custom_pricing.csv");' . "\n";
echo "\n// Or set pricing table path after instantiation\n";
echo '$calculator->setPricingTablePath("/path/to/custom_pricing.csv");' . "\n";

echo "\nFor CLI usage with custom pricing tables:\n";
echo "  php cli/deus_llm_token_calculator.php --list-available-models --pricing-table-path=/path/to/custom_pricing.csv\n";
echo "  php cli/deus_llm_token_calculator.php --model=custom-model --input-token-count=1000 --output-token-count=500 --pricing-table-path=/path/to/custom_pricing.csv\n";

echo "\nCustom CSV format should follow:\n";
echo "  vendor,model,model_api_name,Input Token Price / 1 million token,Cached Input Token / 1 million token,Output Token Price / 1 million token\n";
echo "  OpenAI,GPT-4,gpt-4,\$3.000 / 1M tokens,\$0.300 / 1M tokens,\$15.000 / 1M tokens\n";

echo "\n\n=== Examples Complete ===\n";