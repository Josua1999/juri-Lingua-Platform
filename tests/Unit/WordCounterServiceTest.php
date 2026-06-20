<?php

use App\Services\WordCounterService;
use Illuminate\Http\UploadedFile;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;

test('WordCounterService counts words accurately including tables and accents, and handles reference exclusion', function () {
    // 1. Create a dummy PHPWord document
    $phpWord = new PhpWord();
    
    // Add text section
    $section = $phpWord->addSection();
    $section->addText("Hello, world! This is a test of Juri Lingua word counter."); // 11 words
    $section->addText("José went to the café to study COVID-19."); // 8 words (including 'José', 'café', 'COVID-19')
    
    // Add mathematical expression
    $section->addText("x = y + z"); // 'x', 'y', 'z' are words, '=' and '+' are not. So 3 words.
    
    // Add table
    $table = $section->addTable();
    $row = $table->addRow();
    $cell1 = $row->addCell(2000);
    $cell1->addText("Table cell one"); // 3 words
    $cell2 = $row->addCell(2000);
    $cell2->addText("Cell two 100%"); // 3 words
    
    // Add a normal paragraph that starts with references but isn't a heading
    $section->addText("References are important but this sentence is long so it should not be considered a references heading."); // 18 words
    
    // Add a references heading
    $section->addText("5. REFERENCES"); // heading (2 words when counted, but marks section start)
    
    // Add reference section content
    $section->addText("Smith, J. (2020). Academic writing guide. Journal of Editing, 1(2), 10-15."); // 11 words
    
    // Save to a temporary file
    $tempFile = tempnam(sys_get_temp_dir(), 'word_test') . '.docx';
    $writer = IOFactory::createWriter($phpWord, 'Word2007');
    $writer->save($tempFile);
    
    // Create UploadedFile instance
    $uploadedFile = new UploadedFile(
        $tempFile,
        'test.docx',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        null,
        true
    );
    
    $service = new WordCounterService();
    
    // Test count WITH references
    // 11 + 8 + 3 + 3 + 3 + 17 + 2 (heading) + 11 (ref content) = 58 words.
    $resultWithRef = $service->count($uploadedFile, false);
    
    expect($resultWithRef['has_references'])->toBeTrue();
    expect($resultWithRef['word_count'])->toBe(58);
    
    // Test count WITHOUT references
    // Stops at "5. REFERENCES", so only first 6 parts are counted.
    // 11 + 8 + 3 + 3 + 3 + 17 = 45 words.
    $resultWithoutRef = $service->count($uploadedFile, true);
    expect($resultWithoutRef['word_count'])->toBe(45);
    
    // Clean up
    @unlink($tempFile);
});
