<?php

$finder = PhpCsFixer\Finder::create()
    ->exclude('vendor')
    ->in(__DIR__ . '/../app/src')
    ->in(__DIR__ . '/../app/tests');

$config = new PhpCsFixer\Config();
return $config
    ->setParallelConfig(PhpCsFixer\Runner\Parallel\ParallelConfigFactory::detect())
    ->setFinder($finder)
    ->setUsingCache(false)
    ->setRiskyAllowed(true)
    // PHP CS Fixer does not officially support PHP 8.6 yet. Remove once it does.
    ->setUnsupportedPhpVersionAllowed(true)
    ->setRules([
        '@PSR12' => true,
        'simplified_null_return' => false,
        'concat_space' => ['spacing' => 'one'],
        'phpdoc_summary' => false,
        'linebreak_after_opening_tag' => true,
        'phpdoc_order' => true,
        'declare_strict_types' => true,
        'no_superfluous_phpdoc_tags' => true,
        'yoda_style' => false,
        'phpdoc_types_order' => ['null_adjustment' => 'none', 'sort_algorithm' => 'none'],
        'trailing_comma_in_multiline' => ['elements' => ['arguments', 'arrays', 'match', 'parameters']],
        'single_line_throw' => false,
        'visibility_required' => true,
        'native_function_invocation' => true,
        'native_constant_invocation' => true,
        'modernize_strpos' => true,
    ]);
