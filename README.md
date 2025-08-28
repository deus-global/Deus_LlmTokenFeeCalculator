# Deus AI Token Fee Guru

A comprehensive PHP tool for calculating Large Language Model (LLM) token usage costs with support for cached tokens, multiple users, conversation rounds, and model comparison.

## Features

- **Multi-Model Support**: Calculate costs for different LLM models (GPT-5, GPT-4.1, etc.)
- **Cache-Aware Calculations**: Factor in prompt cache hit rates for accurate cost estimates  
- **Enterprise Scale**: Support for multi-user scenarios and conversation rounds
- **Multiple Output Formats**: Plain text, JSON, and Markdown exports
- **Multi-Language Support**: English (en-US) and Traditional Chinese (zh-TW)
- **Custom Pricing Tables**: Use your own CSV pricing data
- **CLI Interface**: Interactive and command-line modes
- **Chainable API**: Fluent interface with method chaining

## Installation

### Via Composer (Recommended)

```bash
composer require deus-ai/token-fee-guru
```

### Manual Installation

Clone or download this repository to your project directory.

## Quick Start

### CLI Usage

#### With Composer Installation
```bash
# After composer install, CLI is available in vendor/bin
./vendor/bin/deus_llm_token_calculator.php --list-available-models

# Or use Composer scripts
composer run cli -- --model=gpt-5-mini --input-token-count=1000 --output-token-count=500
```

#### Manual Installation
```bash
# Basic calculation
php cli/deus_llm_token_calculator.php --model=gpt-5-mini --input-token-count=2000 --output-token-count=1000

# Enterprise scenario with cache
php cli/deus_llm_token_calculator.php --model=gpt-5 --input-token-count=5000 --output-token-count=3000 --cache-hit-rate=0.3 --conversation-rounds=20 --user-count=500

# Compare multiple models
php cli/deus_llm_token_calculator.php --compare-models=gpt-5,gpt-5-mini,gpt-5-nano --input-token-count=1000 --output-token-count=500

# Export as JSON
php cli/deus_llm_token_calculator.php --model=gpt-5-mini --input-token-count=1000 --output-token-count=500 --output-format=json

# Interactive mode
php cli/deus_llm_token_calculator.php --interactive-mode

# List available models
php cli/deus_llm_token_calculator.php --list-available-models
```

### PHP API Usage

#### With Composer Autoloading
```php
require_once 'vendor/autoload.php';
use DeusLlmTokenFeeCalculator\V1\Admin\Service\Deus_LlmTokenFeeCalculator_Service;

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

#### Manual Installation
```php
require_once('Deus_LlmTokenFeeCalculator/v1/Admin/Service/Deus_LlmTokenFeeCalculator_Service.php');
use DeusLlmTokenFeeCalculator\V1\Admin\Service\Deus_LlmTokenFeeCalculator_Service;

$calculator = new Deus_LlmTokenFeeCalculator_Service();
// ... same usage as above
```

### Composer Scripts

After installing via Composer, you can use these convenient scripts:

```bash
# Run tests
composer test

# Show usage examples
composer examples

# Launch CLI (with arguments)
composer cli -- --list-available-models
```

## Directory Structure

```
Deus_LlmTokenFeeCalculator/
└── v1/
    └── Admin/
        ├── Service/                 # Core business logic
        │   └── Deus_LlmTokenFeeCalculator_Service.php
        ├── Test/                    # Tests and examples
        │   ├── Deus_LlmTokenFeeCalculator_Comprehensive_Test_Executor.php
        │   └── usage_example.php
        └── README.md               # Detailed API documentation
cli/
└── deus_llm_token_calculator.php  # CLI interface
data/
├── ai_token_pricing_table.csv     # Default pricing data
└── prd.md                         # Product requirements
```

## Pricing Data Format

The system uses CSV files for pricing data. Default format:

```csv
vendor,model,model_api_name,input_token_price,cached_input_token_price,output_token_price,currency
OpenAI,GPT-5,gpt-5,1.25,0.13,10.00,USD
OpenAI,GPT-5 mini,gpt-5-mini,0.25,0.03,2.00,USD
```

All prices are per 1 million tokens (as per PRD requirements).

## CLI Parameters

### Core Parameters
- `--model=MODEL` - Model name (e.g., gpt-5-mini)
- `--input-token-count=NUM` - Input tokens per conversation
- `--output-token-count=NUM` - Output tokens per conversation
- `--cache-hit-rate=RATE` - Cache hit rate (0.0 to 1.0)
- `--conversation-rounds=NUM` - Conversations per user
- `--user-count=NUM` - Number of users

### Output Options
- `--output-format=FORMAT` - text, json, or markdown
- `--output-file=FILE` - Save to file
- `--language=LANG` - en-US or zh-TW

### Advanced Features
- `--compare-models=MODELS` - Compare multiple models (comma-separated)
- `--pricing-table-path=PATH` - Custom pricing CSV file
- `--interactive-mode` - Interactive CLI session
- `--list-available-models` - Show available models
- `--show-pricing-data` - Show detailed pricing info

## Complete CLI Examples

### Basic Usage Examples

#### Simple Single Model Calculation
```bash
# Minimal calculation
php cli/deus_llm_token_calculator.php --model=gpt-5-mini --input-token-count=1000 --output-token-count=500

# With cache hit rate
php cli/deus_llm_token_calculator.php --model=gpt-5-mini --input-token-count=2000 --output-token-count=1000 --cache-hit-rate=0.1
```

#### Multi-User Scenarios
```bash
# Small team (10 users, 5 conversations each)
php cli/deus_llm_token_calculator.php --model=gpt-5 --input-token-count=3000 --output-token-count=1500 --user-count=10 --conversation-rounds=5

# Enterprise scale (1000 users, 50 conversations each)
php cli/deus_llm_token_calculator.php --model=gpt-5-mini --input-token-count=5000 --output-token-count=2000 --cache-hit-rate=0.3 --conversation-rounds=50 --user-count=1000
```

### Information & Discovery

#### List Available Models
```bash
# Show all available models
php cli/deus_llm_token_calculator.php --list-available-models

# With custom pricing table
php cli/deus_llm_token_calculator.php --list-available-models --pricing-table-path=/path/to/custom_pricing.csv
```

#### Show Pricing Information
```bash
# Display detailed pricing data
php cli/deus_llm_token_calculator.php --show-pricing-data

# In different languages
php cli/deus_llm_token_calculator.php --show-pricing-data --language=zh-TW
php cli/deus_llm_token_calculator.php --show-pricing-data --language=en-US
```

#### Help and Usage
```bash
# Show help information
php cli/deus_llm_token_calculator.php --help
php cli/deus_llm_token_calculator.php -h
```

### Model Comparison Examples

#### Compare All GPT-5 Models
```bash
# Basic comparison
php cli/deus_llm_token_calculator.php --compare-models=gpt-5,gpt-5-mini,gpt-5-nano --input-token-count=1000 --output-token-count=500

# With caching scenarios
php cli/deus_llm_token_calculator.php --compare-models=gpt-5,gpt-5-mini,gpt-5-nano --input-token-count=10000 --output-token-count=5000 --cache-hit-rate=0.25
```

#### Enterprise Model Comparison
```bash
# Large scale comparison
php cli/deus_llm_token_calculator.php \
  --compare-models=gpt-5,gpt-5-mini,gpt-5-nano,gpt-4.1,gpt-4.1-mini \
  --input-token-count=5000 \
  --output-token-count=2000 \
  --cache-hit-rate=0.2 \
  --conversation-rounds=100 \
  --user-count=500
```

### Output Format Examples

#### Plain Text Output (Default)
```bash
# Standard text output
php cli/deus_llm_token_calculator.php --model=gpt-5-mini --input-token-count=1000 --output-token-count=500

# Text output in Chinese
php cli/deus_llm_token_calculator.php --model=gpt-5-mini --input-token-count=1000 --output-token-count=500 --language=zh-TW
```

#### JSON Output
```bash
# JSON format
php cli/deus_llm_token_calculator.php --model=gpt-5-mini --input-token-count=1000 --output-token-count=500 --output-format=json

# JSON with model comparison
php cli/deus_llm_token_calculator.php --compare-models=gpt-5,gpt-5-mini --input-token-count=1000 --output-token-count=500 --output-format=json

# Legacy JSON flag (still supported)
php cli/deus_llm_token_calculator.php --model=gpt-5-mini --input-token-count=1000 --output-token-count=500 --export-json
```

#### Markdown Output
```bash
# Markdown format
php cli/deus_llm_token_calculator.php --model=gpt-5-mini --input-token-count=1000 --output-token-count=500 --output-format=markdown

# Markdown comparison table
php cli/deus_llm_token_calculator.php --compare-models=gpt-5,gpt-5-mini,gpt-5-nano --input-token-count=1000 --output-token-count=500 --output-format=markdown
```

### File Output Examples

#### Save to Files
```bash
# Save JSON to file
php cli/deus_llm_token_calculator.php --model=gpt-5-mini --input-token-count=1000 --output-token-count=500 --output-format=json --output-file=results.json

# Save markdown comparison to file
php cli/deus_llm_token_calculator.php --compare-models=gpt-5,gpt-5-mini,gpt-5-nano --input-token-count=1000 --output-token-count=500 --output-format=markdown --output-file=comparison.md

# Save text output to file
php cli/deus_llm_token_calculator.php --model=gpt-5 --input-token-count=5000 --output-token-count=3000 --cache-hit-rate=0.3 --output-file=enterprise_cost.txt
```

### Interactive Mode Examples

#### Interactive CLI Session
```bash
# Launch interactive mode
php cli/deus_llm_token_calculator.php --interactive-mode

# Interactive mode with language preference
php cli/deus_llm_token_calculator.php --interactive-mode --language=zh-TW
```

### Custom Pricing Table Examples

#### Using Custom Pricing Data
```bash
# List models from custom pricing table
php cli/deus_llm_token_calculator.php --list-available-models --pricing-table-path=/path/to/custom_pricing.csv

# Calculate with custom pricing
php cli/deus_llm_token_calculator.php --model=custom-model --input-token-count=1000 --output-token-count=500 --pricing-table-path=/path/to/custom_pricing.csv

# Compare custom models
php cli/deus_llm_token_calculator.php --compare-models=custom-model-1,custom-model-2 --input-token-count=1000 --output-token-count=500 --pricing-table-path=/path/to/custom_pricing.csv

# Show custom pricing data
php cli/deus_llm_token_calculator.php --show-pricing-data --pricing-table-path=/path/to/custom_pricing.csv
```

### Real-World Scenario Examples

#### Chatbot Cost Estimation (High Cache Hit Rate)
```bash
# Chatbot with system prompts (70% cache hit rate)
php cli/deus_llm_token_calculator.php \
  --model=gpt-5-mini \
  --input-token-count=8000 \
  --output-token-count=2000 \
  --cache-hit-rate=0.7 \
  --conversation-rounds=50 \
  --user-count=200 \
  --output-format=json \
  --output-file=chatbot_costs.json
```

#### API Service Cost Planning
```bash
# API service cost analysis
php cli/deus_llm_token_calculator.php \
  --model=gpt-5 \
  --input-token-count=3000 \
  --output-token-count=1500 \
  --cache-hit-rate=0.15 \
  --conversation-rounds=1000 \
  --user-count=50 \
  --output-format=markdown \
  --output-file=api_service_costs.md
```

#### Content Generation Service
```bash
# Content generation with minimal caching
php cli/deus_llm_token_calculator.php \
  --model=gpt-5-nano \
  --input-token-count=2000 \
  --output-token-count=4000 \
  --cache-hit-rate=0.05 \
  --conversation-rounds=200 \
  --user-count=100 \
  --language=zh-TW \
  --output-format=json
```

#### Cost Optimization Analysis
```bash
# Compare all models for cost optimization
php cli/deus_llm_token_calculator.php \
  --compare-models=gpt-5,gpt-5-mini,gpt-5-nano,gpt-4.1,gpt-4.1-mini \
  --input-token-count=10000 \
  --output-token-count=5000 \
  --cache-hit-rate=0.3 \
  --conversation-rounds=100 \
  --user-count=1000 \
  --output-format=markdown \
  --output-file=cost_optimization.md \
  --language=en-US
```

### Advanced Parameter Combinations

#### All Parameters Example
```bash
# Using all available parameters
php cli/deus_llm_token_calculator.php \
  --model=gpt-5 \
  --input-token-count=15000 \
  --output-token-count=7500 \
  --cache-hit-rate=0.4 \
  --conversation-rounds=25 \
  --user-count=200 \
  --pricing-table-path=/path/to/custom_pricing.csv \
  --language=zh-TW \
  --output-format=json \
  --output-file=comprehensive_analysis.json
```

#### Batch Analysis Scripts
```bash
# Create multiple reports
php cli/deus_llm_token_calculator.php --compare-models=gpt-5,gpt-5-mini --input-token-count=1000 --output-token-count=500 --output-format=json --output-file=basic_comparison.json
php cli/deus_llm_token_calculator.php --compare-models=gpt-5,gpt-5-mini --input-token-count=1000 --output-token-count=500 --cache-hit-rate=0.5 --output-format=json --output-file=cached_comparison.json
php cli/deus_llm_token_calculator.php --compare-models=gpt-5,gpt-5-mini --input-token-count=1000 --output-token-count=500 --user-count=100 --output-format=json --output-file=scaled_comparison.json
```

### Language-Specific Examples

#### Traditional Chinese Interface
```bash
# All output in Traditional Chinese
php cli/deus_llm_token_calculator.php --model=gpt-5-mini --input-token-count=1000 --output-token-count=500 --language=zh-TW

# Chinese interactive mode
php cli/deus_llm_token_calculator.php --interactive-mode --language=zh-TW

# Chinese model comparison
php cli/deus_llm_token_calculator.php --compare-models=gpt-5,gpt-5-mini --input-token-count=1000 --output-token-count=500 --language=zh-TW --output-format=markdown
```

#### English Interface (Default)
```bash
# Explicit English (same as default)
php cli/deus_llm_token_calculator.php --model=gpt-5-mini --input-token-count=1000 --output-token-count=500 --language=en-US

# English help
php cli/deus_llm_token_calculator.php --help --language=en-US
```

## Testing

Run the comprehensive test suite:
```bash
php Deus_LlmTokenFeeCalculator/v1/Admin/Test/Deus_LlmTokenFeeCalculator_Comprehensive_Test_Executor.php
```

View usage examples:
```bash
php Deus_LlmTokenFeeCalculator/v1/Admin/Test/usage_example.php
```

## Key Features Explained

### Cache-Aware Pricing
The system understands that cached tokens (prompt cache hits) are typically priced at 90% savings compared to regular input tokens. Cache hit rate only applies to input tokens, not output tokens.

### Multi-User Scaling
Perfect for enterprise scenarios where you need to calculate costs across:
- Multiple users (user_count)
- Multiple conversations per user (conversation_rounds)
- Different models and configurations

### Flexible Output Formats
- **Text**: Human-readable console output
- **JSON**: Structured data for APIs and integrations
- **Markdown**: Documentation-friendly tables

### Multi-Language Support
Full internationalization with comprehensive translations for English and Traditional Chinese interfaces.

## Requirements

- PHP 7.0 or higher
- No external dependencies required
- CSV file with pricing data

## Architecture

- **Service Layer**: Core business logic (`Deus_LlmTokenFeeCalculator_Service`)
- **CLI Layer**: Command-line interface with parameter parsing
- **Data Layer**: CSV-based pricing data with custom table support
- **Translation Layer**: Multi-language support system

## License

This project follows the Deus AI development standards and conventions.

---

For detailed API documentation, see: `Deus_LlmTokenFeeCalculator/v1/Admin/README.md`