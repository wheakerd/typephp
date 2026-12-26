<?php

use TypePhp\CompilerTest;

final class ObjectAccumulationTest extends BaseTest
{
    private function body(string $code, string $name): string
    {
        self::assertSame(1, preg_match('/php_' . $name . '\([^\n]*\) \{(.*?)\n\}/s', $code, $match));
        return $match[1];
    }

    public function testCheckedArithmeticUsesOrderedPropertySnapshots(): void
    {
        global $translator;
        $translator = CompilerTest::create(TYPEPHP_ROOT_PATH);
        $file = TYPEPHP_ROOT_PATH . '/phpunit/code/object-accumulation.php';
        $translator->addFiles([$file]);
        $translator->prepareFile($file);
        $code = file_get_contents($translator->convertFile($file));

        $fast = $this->body($code, 'accumulatelines');
        foreach (['intAddOverflow', 'intSubOverflow', 'intMulOverflow', 'typephp_numeric_field(',
                  'typephp_cast_field<php::Bool>', 'typephp_field_or(nullptr,', 'typephp_copy_nested_dim('] as $op) {
            self::assertStringContainsString($op, $fast);
        }
        self::assertSame(7, substr_count($fast, 'typephp_snapshot_field('));
        self::assertSame(7, substr_count($fast, 'typephp_release_field('));
        foreach (['linetotals', 'otherlines'] as $name) {
            self::assertStringNotContainsString('intMulOverflow', $this->body($code, $name));
        }
    }
}
