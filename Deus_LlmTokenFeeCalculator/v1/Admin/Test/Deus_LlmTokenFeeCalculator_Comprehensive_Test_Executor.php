<?php

$currentWorkingDirectory = getcwd();
$_SERVER['DOCUMENT_ROOT'] = $currentWorkingDirectory;

require_once($_SERVER['DOCUMENT_ROOT'] . '/Deus_LlmTokenFeeCalculator/v1/Admin/Service/Deus_LlmTokenFeeCalculator_Service.php');

use Deus_LlmTokenFeeCalculator\V1\Admin\Service\Deus_LlmTokenFeeCalculator_Service;

class Deus_LlmTokenFeeCalculator_Comprehensive_Test_Executor
{
    private $llmTokenFeeCalculatorService;
    private $testResults = [];
    
    public function __construct()
    {
        echo "=== LLM Token Fee Calculator Comprehensive Test Executor ===\n\n";
        $this->llmTokenFeeCalculatorService = new Deus_LlmTokenFeeCalculator_Service();
    }
    
    public function executeAllTests()
    {
        $this->testBasicServiceInitialization();
        $this->testChainableSetterMethods();
        $this->testSingleModelCalculation();
        $this->testMultipleModelComparison();
        $this->testCachedTokenCalculation();
        $this->testLargeScaleCalculation();
        $this->testErrorHandling();
        $this->testPricingDataAccess();
        $this->displayTestSummary();
    }
    
    private function testBasicServiceInitialization()
    {
        echo "Testing Basic Service Initialization...\n";
        
        try {
            $availableModels = $this->llmTokenFeeCalculatorService->getAvailableModels();
            $pricingData = $this->llmTokenFeeCalculatorService->getPricingData();
            
            $this->recordTestResult(
                'Basic Service Initialization',
                !empty($availableModels) && !empty($pricingData),
                'Service initialized and loaded pricing data'
            );
            
            echo "Available Models: " . implode(', ', $availableModels) . "\n";
            echo "Pricing Data Count: " . count($pricingData) . " models\n\n";
            
        } catch (Exception $e) {
            $this->recordTestResult('Basic Service Initialization', false, $e->getMessage());
        }
    }
    
    private function testChainableSetterMethods()
    {
        echo "Testing Chainable Setter Methods...\n";
        
        try {
            $result = $this->llmTokenFeeCalculatorService
                ->setModelName('gpt-5')
                ->setInputTokenCount(1000)
                ->setOutputTokenCount(500)
                ->setEstimatedPromptCacheHitRate(0.3)
                ->setConversationRoundCount(5)
                ->setUserCount(10);
            
            $chainableTest = ($result instanceof Deus_LlmTokenFeeCalculator_Service);
            
            $this->recordTestResult(
                'Chainable Setter Methods',
                $chainableTest,
                'All setter methods return $this for method chaining'
            );
            
            echo "Model Name: " . $this->llmTokenFeeCalculatorService->getModelName() . "\n";
            echo "Input Tokens: " . $this->llmTokenFeeCalculatorService->getInputTokenCount() . "\n";
            echo "Output Tokens: " . $this->llmTokenFeeCalculatorService->getOutputTokenCount() . "\n";
            echo "Cache Hit Rate: " . $this->llmTokenFeeCalculatorService->getEstimatedPromptCacheHitRate() . "\n";
            echo "Conversation Rounds: " . $this->llmTokenFeeCalculatorService->getConversationRoundCount() . "\n";
            echo "User Count: " . $this->llmTokenFeeCalculatorService->getUserCount() . "\n\n";
            
        } catch (Exception $e) {
            $this->recordTestResult('Chainable Setter Methods', false, $e->getMessage());
        }
    }
    
    private function testSingleModelCalculation()
    {
        echo "Testing Single Model Token Fee Calculation...\n";
        
        try {
            $calculation = $this->llmTokenFeeCalculatorService
                ->resetCalculationParameters()
                ->setModelName('gpt-5-mini')
                ->setInputTokenCount(5000)
                ->setOutputTokenCount(2000)
                ->setEstimatedPromptCacheHitRate(0.2)
                ->setConversationRoundCount(3)
                ->setUserCount(5)
                ->calculateTokenFeeCost();
            
            $hasRequiredFields = isset($calculation['cost_breakdown']) &&
                               isset($calculation['model_name']) &&
                               isset($calculation['pricing_info']);
            
            $this->recordTestResult(
                'Single Model Calculation',
                $hasRequiredFields,
                'Successfully calculated token fee cost with all required fields'
            );
            
            echo "Model: " . $calculation['model_name'] . "\n";
            echo "Regular Input Tokens: " . $calculation['regular_input_tokens'] . "\n";
            echo "Cached Input Tokens: " . $calculation['cached_input_tokens'] . "\n";
            echo "Total Cost for All Users: $" . $calculation['cost_breakdown']['total_cost_for_all_users'] . "\n\n";
            
        } catch (Exception $e) {
            $this->recordTestResult('Single Model Calculation', false, $e->getMessage());
        }
    }
    
    private function testMultipleModelComparison()
    {
        echo "Testing Multiple Model Comparison...\n";
        
        try {
            $comparison = $this->llmTokenFeeCalculatorService
                ->resetCalculationParameters()
                ->setInputTokenCount(10000)
                ->setOutputTokenCount(5000)
                ->setEstimatedPromptCacheHitRate(0.25)
                ->setConversationRoundCount(2)
                ->setUserCount(3)
                ->calculateMultipleModelComparison(['gpt-5', 'gpt-5-mini', 'gpt-5-nano']);
            
            $hasComparisonResults = isset($comparison['model_comparison_results']) &&
                                  count($comparison['model_comparison_results']) === 3;
            
            $this->recordTestResult(
                'Multiple Model Comparison',
                $hasComparisonResults,
                'Successfully compared costs across multiple models'
            );
            
            echo "Comparison Parameters:\n";
            foreach ($comparison['comparison_parameters'] as $key => $value) {
                echo "  $key: $value\n";
            }
            
            echo "\nModel Costs:\n";
            foreach ($comparison['model_comparison_results'] as $model => $result) {
                if (isset($result['cost_breakdown'])) {
                    echo "  $model: $" . $result['cost_breakdown']['total_cost_for_all_users'] . "\n";
                }
            }
            echo "\n";
            
        } catch (Exception $e) {
            $this->recordTestResult('Multiple Model Comparison', false, $e->getMessage());
        }
    }
    
    private function testCachedTokenCalculation()
    {
        echo "Testing Cached Token Calculation Logic...\n";
        
        try {
            $this->llmTokenFeeCalculatorService
                ->resetCalculationParameters()
                ->setModelName('gpt-5')
                ->setInputTokenCount(1000)
                ->setOutputTokenCount(0)
                ->setEstimatedPromptCacheHitRate(0.5)
                ->setConversationRoundCount(1)
                ->setUserCount(1);
            
            $calculation = $this->llmTokenFeeCalculatorService->calculateTokenFeeCost();
            
            $expectedCachedTokens = 1000 * 0.5;
            $expectedRegularTokens = 1000 - $expectedCachedTokens;
            
            $cachedTokensCorrect = ($calculation['cached_input_tokens'] == $expectedCachedTokens);
            $regularTokensCorrect = ($calculation['regular_input_tokens'] == $expectedRegularTokens);
            
            $this->recordTestResult(
                'Cached Token Calculation Logic',
                $cachedTokensCorrect && $regularTokensCorrect,
                'Cached and regular token calculations are accurate'
            );
            
            echo "Input Tokens: " . $calculation['input_token_count'] . "\n";
            echo "Cache Hit Rate: " . $calculation['estimated_prompt_cache_hit_rate'] . "\n";
            echo "Cached Tokens: " . $calculation['cached_input_tokens'] . "\n";
            echo "Regular Tokens: " . $calculation['regular_input_tokens'] . "\n\n";
            
        } catch (Exception $e) {
            $this->recordTestResult('Cached Token Calculation Logic', false, $e->getMessage());
        }
    }
    
    private function testLargeScaleCalculation()
    {
        echo "Testing Large Scale Calculation (Enterprise Scenario)...\n";
        
        try {
            $calculation = $this->llmTokenFeeCalculatorService
                ->resetCalculationParameters()
                ->setModelName('gpt-5-nano')
                ->setInputTokenCount(50000)
                ->setOutputTokenCount(25000)
                ->setEstimatedPromptCacheHitRate(0.4)
                ->setConversationRoundCount(100)
                ->setUserCount(1000)
                ->calculateTokenFeeCost();
            
            $totalCost = $calculation['cost_breakdown']['total_cost_for_all_users'];
            $costCalculated = ($totalCost > 0);
            
            $this->recordTestResult(
                'Large Scale Calculation',
                $costCalculated,
                'Successfully calculated costs for enterprise-scale usage'
            );
            
            echo "Enterprise Scenario:\n";
            echo "  Users: " . number_format($calculation['user_count']) . "\n";
            echo "  Conversations per User: " . number_format($calculation['conversation_round_count']) . "\n";
            echo "  Total Input Tokens per Conversation: " . number_format($calculation['input_token_count']) . "\n";
            echo "  Total Output Tokens per Conversation: " . number_format($calculation['output_token_count']) . "\n";
            echo "  Total Cost: $" . number_format($totalCost, 2) . "\n\n";
            
        } catch (Exception $e) {
            $this->recordTestResult('Large Scale Calculation', false, $e->getMessage());
        }
    }
    
    private function testErrorHandling()
    {
        echo "Testing Error Handling...\n";
        
        try {
            $errorCount = 0;
            
            try {
                $this->llmTokenFeeCalculatorService
                    ->resetCalculationParameters()
                    ->calculateTokenFeeCost();
            } catch (Exception $e) {
                $errorCount++;
                echo "  Expected error for missing model name: " . $e->getMessage() . "\n";
            }
            
            try {
                $this->llmTokenFeeCalculatorService
                    ->resetCalculationParameters()
                    ->setModelName('non-existent-model')
                    ->calculateTokenFeeCost();
            } catch (Exception $e) {
                $errorCount++;
                echo "  Expected error for invalid model: " . $e->getMessage() . "\n";
            }
            
            $this->recordTestResult(
                'Error Handling',
                $errorCount === 2,
                'Proper error handling for invalid inputs'
            );
            
            echo "\n";
            
        } catch (Exception $e) {
            $this->recordTestResult('Error Handling', false, $e->getMessage());
        }
    }
    
    private function testPricingDataAccess()
    {
        echo "Testing Pricing Data Access Methods...\n";
        
        try {
            $pricingData = $this->llmTokenFeeCalculatorService->getPricingData();
            $availableModels = $this->llmTokenFeeCalculatorService->getAvailableModels();
            
            $hasPricingData = !empty($pricingData);
            $hasAvailableModels = !empty($availableModels);
            
            $this->recordTestResult(
                'Pricing Data Access',
                $hasPricingData && $hasAvailableModels,
                'Successfully accessed pricing data and model list'
            );
            
            echo "Pricing Data Sample:\n";
            foreach ($pricingData as $model => $data) {
                echo "  $model: Input \${$data['input_token_price']}, Output \${$data['output_token_price']}\n";
                break;
            }
            echo "\n";
            
        } catch (Exception $e) {
            $this->recordTestResult('Pricing Data Access', false, $e->getMessage());
        }
    }
    
    private function recordTestResult($testName, $passed, $message)
    {
        $this->testResults[] = [
            'name' => $testName,
            'passed' => $passed,
            'message' => $message
        ];
        
        echo ($passed ? "✓ PASSED" : "✗ FAILED") . ": $message\n";
    }
    
    private function displayTestSummary()
    {
        echo "=== Test Summary ===\n";
        
        $totalTests = count($this->testResults);
        $passedTests = array_reduce($this->testResults, function($count, $result) {
            return $count + ($result['passed'] ? 1 : 0);
        }, 0);
        
        echo "Total Tests: $totalTests\n";
        echo "Passed: $passedTests\n";
        echo "Failed: " . ($totalTests - $passedTests) . "\n";
        echo "Success Rate: " . round(($passedTests / $totalTests) * 100, 2) . "%\n\n";
        
        if ($passedTests === $totalTests) {
            echo "🎉 All tests passed! LLM Token Fee Calculator Service is working correctly.\n";
        } else {
            echo "⚠️  Some tests failed. Please review the failed tests above.\n";
        }
    }
}

$testExecutor = new Deus_LlmTokenFeeCalculator_Comprehensive_Test_Executor();
$testExecutor->executeAllTests();