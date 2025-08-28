<?php

namespace DeusLlmTokenFeeCalculator\V1\Admin\Service;

class Deus_LlmTokenFeeCalculator_Service
{
    private $pricingTablePath;
    private $pricingData = [];
    
    private $modelName;
    private $inputTokenCount = 0;
    private $outputTokenCount = 0;
    private $estimatedPromptCacheHitRate = 0.0;
    private $conversationRoundCount = 1;
    private $userCount = 1;

    public function __construct($pricingTablePath = null)
    {
        if ($pricingTablePath === null) {
            $this->pricingTablePath = $this->getDefaultPricingTablePath();
        } else {
            $this->pricingTablePath = $pricingTablePath;
        }
        
        $this->loadPricingDataFromCsvFile();
    }

    private function getDefaultPricingTablePath()
    {
        // Try multiple potential locations for the default pricing table
        $possiblePaths = [
            // Standalone installation
            $_SERVER['DOCUMENT_ROOT'] . '/data/ai_token_pricing_table.csv',
            // From service directory
            __DIR__ . '/../../../../../data/ai_token_pricing_table.csv',
            // Composer package installation
            __DIR__ . '/../../../../../../data/ai_token_pricing_table.csv',
            // Relative to current working directory
            getcwd() . '/data/ai_token_pricing_table.csv',
        ];

        foreach ($possiblePaths as $path) {
            if (file_exists($path)) {
                return $path;
            }
        }

        // Fallback to the original path if none found
        return $_SERVER['DOCUMENT_ROOT'] . '/data/ai_token_pricing_table.csv';
    }

    public function setModelName($modelName)
    {
        $this->modelName = $modelName;
        return $this;
    }

    public function setInputTokenCount($inputTokenCount)
    {
        $this->inputTokenCount = (int)$inputTokenCount;
        return $this;
    }

    public function setOutputTokenCount($outputTokenCount)
    {
        $this->outputTokenCount = (int)$outputTokenCount;
        return $this;
    }

    public function setEstimatedPromptCacheHitRate($estimatedPromptCacheHitRate)
    {
        $this->estimatedPromptCacheHitRate = (float)$estimatedPromptCacheHitRate;
        return $this;
    }

    public function setConversationRoundCount($conversationRoundCount)
    {
        $this->conversationRoundCount = (int)$conversationRoundCount;
        return $this;
    }

    public function setUserCount($userCount)
    {
        $this->userCount = (int)$userCount;
        return $this;
    }

    public function getModelName()
    {
        return $this->modelName;
    }

    public function getInputTokenCount()
    {
        return $this->inputTokenCount;
    }

    public function getOutputTokenCount()
    {
        return $this->outputTokenCount;
    }

    public function getEstimatedPromptCacheHitRate()
    {
        return $this->estimatedPromptCacheHitRate;
    }

    public function getConversationRoundCount()
    {
        return $this->conversationRoundCount;
    }

    public function getUserCount()
    {
        return $this->userCount;
    }

    public function getAvailableModels()
    {
        return array_keys($this->pricingData);
    }

    public function calculateTokenFeeCost()
    {
        if (!$this->modelName) {
            throw new \InvalidArgumentException('Model name is required');
        }

        if (!isset($this->pricingData[$this->modelName])) {
            throw new \InvalidArgumentException('Model "' . $this->modelName . '" not found in pricing data');
        }

        $modelPricing = $this->pricingData[$this->modelName];
        
        $inputTokenPrice = $modelPricing['input_token_price'];
        $cachedInputTokenPrice = $modelPricing['cached_input_token_price'];
        $outputTokenPrice = $modelPricing['output_token_price'];

        $cachedInputTokens = $this->inputTokenCount * $this->estimatedPromptCacheHitRate;
        $regularInputTokens = $this->inputTokenCount - $cachedInputTokens;

        $inputCost = ($regularInputTokens * $inputTokenPrice) / 1000000;
        $cachedInputCost = ($cachedInputTokens * $cachedInputTokenPrice) / 1000000;
        $outputCost = ($this->outputTokenCount * $outputTokenPrice) / 1000000;

        $costPerConversation = $inputCost + $cachedInputCost + $outputCost;
        $totalCostForAllConversations = $costPerConversation * $this->conversationRoundCount;
        $totalCostForAllUsers = $totalCostForAllConversations * $this->userCount;

        return [
            'model_name' => $this->modelName,
            'input_token_count' => $this->inputTokenCount,
            'output_token_count' => $this->outputTokenCount,
            'estimated_prompt_cache_hit_rate' => $this->estimatedPromptCacheHitRate,
            'conversation_round_count' => $this->conversationRoundCount,
            'user_count' => $this->userCount,
            'cached_input_tokens' => $cachedInputTokens,
            'regular_input_tokens' => $regularInputTokens,
            'cost_breakdown' => [
                'regular_input_cost' => round($inputCost, 6),
                'cached_input_cost' => round($cachedInputCost, 6),
                'output_cost' => round($outputCost, 6),
                'cost_per_conversation' => round($costPerConversation, 6),
                'total_cost_for_all_conversations' => round($totalCostForAllConversations, 6),
                'total_cost_for_all_users' => round($totalCostForAllUsers, 6)
            ],
            'pricing_info' => $modelPricing
        ];
    }

    public function calculateMultipleModelComparison($modelNames)
    {
        if (!is_array($modelNames)) {
            throw new \InvalidArgumentException('Model names must be an array');
        }

        $originalModelName = $this->modelName;
        $comparisonResults = [];

        foreach ($modelNames as $modelName) {
            $this->setModelName($modelName);
            try {
                $comparisonResults[$modelName] = $this->calculateTokenFeeCost();
            } catch (\Exception $e) {
                $comparisonResults[$modelName] = ['error' => $e->getMessage()];
            }
        }

        $this->modelName = $originalModelName;

        return [
            'comparison_parameters' => [
                'input_token_count' => $this->inputTokenCount,
                'output_token_count' => $this->outputTokenCount,
                'estimated_prompt_cache_hit_rate' => $this->estimatedPromptCacheHitRate,
                'conversation_round_count' => $this->conversationRoundCount,
                'user_count' => $this->userCount
            ],
            'model_comparison_results' => $comparisonResults
        ];
    }

    private function loadPricingDataFromCsvFile()
    {
        if (!file_exists($this->pricingTablePath)) {
            throw new \RuntimeException('Pricing table CSV file not found: ' . $this->pricingTablePath);
        }

        $csvData = array_map('str_getcsv', file($this->pricingTablePath));
        $header = array_shift($csvData);

        foreach ($csvData as $row) {
            if (count($row) >= 6) {
                $modelApiName = trim($row[2]);
                
                // Handle both old format (with $ and text) and new format (numeric only)
                $inputTokenPriceValue = trim($row[3]);
                $cachedInputTokenPriceValue = trim($row[4]);
                $outputTokenPriceValue = trim($row[5]);
                
                $inputTokenPrice = $this->extractPriceFromString($inputTokenPriceValue);
                $cachedInputTokenPrice = $this->extractPriceFromString($cachedInputTokenPriceValue);
                $outputTokenPrice = $this->extractPriceFromString($outputTokenPriceValue);
                
                // Extract currency if available (column 6), default to USD
                $currency = (count($row) >= 7) ? trim($row[6]) : 'USD';

                $this->pricingData[$modelApiName] = [
                    'vendor' => trim($row[0]),
                    'model' => trim($row[1]),
                    'model_api_name' => $modelApiName,
                    'input_token_price' => $inputTokenPrice,
                    'cached_input_token_price' => $cachedInputTokenPrice,
                    'output_token_price' => $outputTokenPrice,
                    'currency' => $currency,
                    'raw_input_token_price_string' => $inputTokenPriceValue,
                    'raw_cached_input_token_price_string' => $cachedInputTokenPriceValue,
                    'raw_output_token_price_string' => $outputTokenPriceValue
                ];
            }
        }
    }

    private function extractPriceFromString($priceString)
    {
        // Handle both formats: "$1.25" or "$1.25 / 1M tokens" or plain numeric "1.25"
        if (preg_match('/\$([0-9.]+)/', $priceString, $matches)) {
            // Format with dollar sign: $1.25 or $1.25 / 1M tokens
            return (float)$matches[1];
        } elseif (is_numeric($priceString)) {
            // Plain numeric format: 1.25
            return (float)$priceString;
        }
        return 0.0;
    }

    public function getPricingData()
    {
        return $this->pricingData;
    }

    public function resetCalculationParameters()
    {
        $this->modelName = null;
        $this->inputTokenCount = 0;
        $this->outputTokenCount = 0;
        $this->estimatedPromptCacheHitRate = 0.0;
        $this->conversationRoundCount = 1;
        $this->userCount = 1;
        return $this;
    }
    
    public function setPricingTablePath($pricingTablePath)
    {
        $this->pricingTablePath = $pricingTablePath;
        $this->loadPricingDataFromCsvFile();
        return $this;
    }
    
    public function getPricingTablePath()
    {
        return $this->pricingTablePath;
    }
}