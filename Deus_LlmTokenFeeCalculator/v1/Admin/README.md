# LLM Token Fee Calculator Service

A comprehensive PHP service for calculating Large Language Model (LLM) token usage costs with support for cached tokens, multiple users, conversation rounds, and model comparison.

## Features

- **Multiple Model Support**: Calculate costs for different LLM models
- **Cache-Aware Calculations**: Factor in prompt cache hit rates for accurate cost estimates
- **Multi-User Scenarios**: Calculate costs for enterprise-scale deployments
- **Conversation Rounds**: Support for multi-turn conversations
- **Model Comparison**: Compare costs across different models with the same parameters
- **Chainable API**: Fluent interface with method chaining support
- **Flexible Configuration**: Customizable pricing data source

## Installation

Place the service files in your project directory and include the service class:

```php
// With Composer autoloading
require_once 'vendor/autoload.php';
use DeusLlmTokenFeeCalculator\V1\Admin\Service\Deus_LlmTokenFeeCalculator_Service;

// Or manual include
require_once('path/to/Deus_LlmTokenFeeCalculator_Service.php');
use DeusLlmTokenFeeCalculator\V1\Admin\Service\Deus_LlmTokenFeeCalculator_Service;
```

## Quick Start

### Basic Usage

```php
$calculator = new Deus_LlmTokenFeeCalculator_Service();

$result = $calculator
    ->setModelName('gpt-5-mini')
    ->setInputTokenCount(2000)
    ->setOutputTokenCount(1000)
    ->setEstimatedPromptCacheHitRate(0.1)
    ->setConversationRoundCount(1)
    ->setUserCount(1)
    ->calculateTokenFeeCost();

echo "Total Cost: $" . $result['cost_breakdown']['total_cost_for_all_users'];
```

### Enterprise Scale Calculation

```php
$enterpriseResult = $calculator
    ->resetCalculationParameters()
    ->setModelName('gpt-5')
    ->setInputTokenCount(5000)
    ->setOutputTokenCount(3000)
    ->setEstimatedPromptCacheHitRate(0.3)
    ->setConversationRoundCount(20)
    ->setUserCount(500)
    ->calculateTokenFeeCost();

echo "Enterprise Cost: $" . number_format($enterpriseResult['cost_breakdown']['total_cost_for_all_users'], 2);
```

### Multiple Model Comparison

```php
$comparison = $calculator
    ->setInputTokenCount(10000)
    ->setOutputTokenCount(5000)
    ->setEstimatedPromptCacheHitRate(0.25)
    ->setConversationRoundCount(10)
    ->setUserCount(100)
    ->calculateMultipleModelComparison(['gpt-5', 'gpt-5-mini', 'gpt-5-nano']);

foreach ($comparison['model_comparison_results'] as $model => $result) {
    if (isset($result['cost_breakdown'])) {
        echo "$model: $" . number_format($result['cost_breakdown']['total_cost_for_all_users'], 2) . "\n";
    }
}
```

## Method Reference

### Configuration Methods (Chainable)

- `setModelName($modelName)` - Set the LLM model to use
- `setInputTokenCount($count)` - Set number of input tokens per conversation
- `setOutputTokenCount($count)` - Set number of output tokens per conversation
- `setEstimatedPromptCacheHitRate($rate)` - Set cache hit rate (0.0 to 1.0)
- `setConversationRoundCount($count)` - Set number of conversations per user
- `setUserCount($count)` - Set total number of users

### Calculation Methods

- `calculateTokenFeeCost()` - Calculate cost for configured parameters
- `calculateMultipleModelComparison($modelNames)` - Compare costs across multiple models

### Utility Methods

- `getAvailableModels()` - Get list of supported models
- `getPricingData()` - Get detailed pricing information
- `resetCalculationParameters()` - Reset all parameters to defaults

### Getter Methods

- `getModelName()` - Get current model name
- `getInputTokenCount()` - Get input token count
- `getOutputTokenCount()` - Get output token count
- `getEstimatedPromptCacheHitRate()` - Get cache hit rate
- `getConversationRoundCount()` - Get conversation round count
- `getUserCount()` - Get user count

## Response Format

### Single Model Calculation Response

```php
[
    'model_name' => 'gpt-5-mini',
    'input_token_count' => 2000,
    'output_token_count' => 1000,
    'estimated_prompt_cache_hit_rate' => 0.1,
    'conversation_round_count' => 1,
    'user_count' => 1,
    'cached_input_tokens' => 200.0,
    'regular_input_tokens' => 1800.0,
    'cost_breakdown' => [
        'regular_input_cost' => 0.00045,
        'cached_input_cost' => 0.000005,
        'output_cost' => 0.002,
        'cost_per_conversation' => 0.002455,
        'total_cost_for_all_conversations' => 0.002455,
        'total_cost_for_all_users' => 0.002455
    ],
    'pricing_info' => [
        'vendor' => 'OpenAI',
        'model' => 'GPT-5 mini',
        'input_token_price' => 0.25,
        'cached_input_token_price' => 0.025,
        'output_token_price' => 2.0
    ]
]
```

### Multiple Model Comparison Response

```php
[
    'comparison_parameters' => [
        'input_token_count' => 10000,
        'output_token_count' => 5000,
        'estimated_prompt_cache_hit_rate' => 0.25,
        'conversation_round_count' => 10,
        'user_count' => 100
    ],
    'model_comparison_results' => [
        'gpt-5' => [...],
        'gpt-5-mini' => [...],
        'gpt-5-nano' => [...]
    ]
]
```

## Configuration

### Custom Pricing Table

You can use your own pricing data by providing a custom CSV file path.

#### Constructor Method:
```php
$calculator = new Deus_LlmTokenFeeCalculator_Service('/custom/path/to/pricing_table.csv');
```

#### Setter Method (Chainable):
```php
$calculator = new Deus_LlmTokenFeeCalculator_Service();
$calculator->setPricingTablePath('/custom/path/to/pricing_table.csv');

// Or using method chaining
$result = $calculator
    ->setPricingTablePath('/custom/path/to/pricing_table.csv')
    ->setModelName('custom-model')
    ->setInputTokenCount(1000)
    ->calculateTokenFeeCost();
```

### CSV Format

The pricing CSV file should follow this format:

```csv
vendor,model,model_api_name,input_token_price,cached_input_token_price,output_token_price,currency
OpenAI,GPT-5,gpt-5,1.25,0.13,10.00,USD
OpenAI,GPT-5 mini,gpt-5-mini,0.25,0.03,2.00,USD
```

**Note:** The system supports both the new simplified numeric format and legacy formats with dollar signs and descriptive text (e.g., "$1.25" or "$1.25 / 1M tokens"). All prices are per 1 million tokens as specified in the PRD.

## Use Cases

### 1. Chatbot Cost Estimation
Calculate costs for a chatbot service with system prompts (high cache hit rate):

```php
$chatbotCost = $calculator
    ->setModelName('gpt-5-mini')
    ->setInputTokenCount(8000)  // Including system prompts
    ->setOutputTokenCount(2000)
    ->setEstimatedPromptCacheHitRate(0.7)  // High due to reused system prompts
    ->setConversationRoundCount(50)
    ->setUserCount(200)
    ->calculateTokenFeeCost();
```

### 2. API Service Budgeting
Plan costs for an API service across different models:

```php
$models = ['gpt-5', 'gpt-5-mini', 'gpt-5-nano'];
$comparison = $calculator
    ->setInputTokenCount(5000)
    ->setOutputTokenCount(3000)
    ->setEstimatedPromptCacheHitRate(0.2)
    ->setConversationRoundCount(1000)
    ->setUserCount(50)
    ->calculateMultipleModelComparison($models);
```

### 3. Cache Optimization Analysis
Compare costs with different cache hit rates:

```php
$cacheRates = [0.0, 0.25, 0.5, 0.75];
foreach ($cacheRates as $rate) {
    $result = $calculator
        ->resetCalculationParameters()
        ->setModelName('gpt-5')
        ->setInputTokenCount(10000)
        ->setOutputTokenCount(5000)
        ->setEstimatedPromptCacheHitRate($rate)
        ->calculateTokenFeeCost();
    
    echo "Cache Rate: " . ($rate * 100) . "% - Cost: $" . 
         $result['cost_breakdown']['total_cost_for_all_users'] . "\n";
}
```

## Error Handling

The service throws exceptions for invalid configurations:

- `InvalidArgumentException` - When model name is missing or invalid
- `RuntimeException` - When pricing CSV file is not found

```php
try {
    $result = $calculator->calculateTokenFeeCost();
} catch (InvalidArgumentException $e) {
    echo "Configuration error: " . $e->getMessage();
} catch (RuntimeException $e) {
    echo "System error: " . $e->getMessage();
}
```

## Testing

Run the comprehensive test suite:

```bash
php Test/Deus_LlmTokenFeeCalculator_Comprehensive_Test_Executor.php
```

View usage examples:

```bash
php Test/usage_example.php
```

## Performance Considerations

- Pricing data is loaded once during initialization
- All calculations are performed in-memory
- Method chaining reduces object creation overhead
- Suitable for high-frequency API usage

## CLI Usage

### Using Custom Pricing Tables

The CLI tool supports custom pricing tables via the `--pricing-table-path` parameter:

```bash
# List models from custom pricing table
php cli/deus_llm_token_calculator.php --list-available-models --pricing-table-path=/path/to/custom_pricing.csv

# Calculate costs with custom pricing
php cli/deus_llm_token_calculator.php --model=custom-model --input-token-count=1000 --output-token-count=500 --pricing-table-path=/path/to/custom_pricing.csv

# Compare models from custom pricing table
php cli/deus_llm_token_calculator.php --compare-models=model1,model2 --input-token-count=1000 --output-token-count=500 --pricing-table-path=/path/to/custom_pricing.csv --output-format=json
```

**Custom CSV Format:**
```csv
vendor,model,model_api_name,input_token_price,cached_input_token_price,output_token_price,currency
OpenAI,GPT-4,gpt-4,2.00,0.50,8.00,USD
```

## Requirements

- PHP 7.0 or higher
- CSV file with pricing data
- No external dependencies required