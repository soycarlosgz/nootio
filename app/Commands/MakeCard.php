<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

// Uasge: php spark make:card CARDNAME

class MakeCard extends BaseCommand
{
	// z: is to show at last on the php spark list command
    protected $group       = 'z:Nootio';
    protected $name        = 'make:card';
    protected $description = 'Create base for new Card (Model + Vue + SCSS)';

    public function run(array $params)
    {
        $name = $params[0] ?? null;
        if (!$name) {
            CLI::error('Base Name missing, expected command format: php spark make:card Note');
            return;
        }

        // Creates row on DB and retrieves new ID
        $db = \Config\Database::connect();
        $builder = $db->table('cards_types');
        $builder->insert([
            'name'   => $name,
            'displayName' => ucfirst($name),
            'icon' => 'fa-solid fa-question',
        ]);
        $numNewID = $db->insertID();

        // Filenames
        $baseName = strtolower($name);
        $modelFilename = ucfirst($name) . 'Model';
        $vueFileame   = strtolower($name) . 'Card';
        $scssFilename = strtolower($name) . 'card' ;

        // Paths
        $modelPath = APPPATH . "Models/{$modelFilename}.php";
        $vuePath   = ROOTPATH . "frontend/scripts/components/board/{$vueFileame}.vue";
        $scssPath  = ROOTPATH . "frontend/styles/components/board/_{$scssFilename}.scss";

        // Modelo
        $this->generateFromStub('cardModel.stub', $modelPath, [
            '{{ModelName}}' => $modelFilename,
            '{{name}}'     => $name,
            '{{newID}}'		=> $numNewID
        ]);

        // Vue
         $this->generateFromStub('cardComponent.stub', $vuePath, [
            '{{name}}'    => strtolower($name),
        ]);

        // SCSS
        $this->generateFromStub('cardStyle.stub', $scssPath, [
            '{{name}}' => strtolower($name),
        ]);

        CLI::write("Creation Finished", 'green');
        CLI::newLine();

        CLI::write("Dont Forget!", 'yellow');
        CLI::newLine();
        CLI::write("Controllers:", 'yellow');
        CLI::write("- Añadir la nueva tool en arrGroups app/Libraries/CardLibrary la nueva card: '{name}'", 'light_gray');
        CLI::write("- Añadir load statement en getBoardChildrenCardsen() en /app/Models/BoardModel.php", 'light_gray');
        CLI::write("Model:", 'yellow');
        CLI::write("- Crear la tabla de 'card_{name}'", 'light_gray');
        CLI::write("Vue:", 'yellow');
        CLI::write("- Añadir nuevo item e import en /frontend/scripts/components/board/nodeRegistry.js", 'light_gray');
        CLI::write("Scss:", 'yellow');
        CLI::write("- Añadir @use '{scssName}' en styles/board/_card.scss.", 'light_gray');

        CLI::newLine();
        CLI::write("✅ Card '{$name}' Succesfully Created!.", 'green');
        CLI::write("Task Complete!.", 'green');
    }

    private function generateFromStub(string $stubFile, string $outputPath, array $replacements)
    {
        $stubPath = APPPATH . "Commands/Stubs/{$stubFile}";
        if (!file_exists($stubPath)) {
            CLI::error("Stub not found: {$stubPath}");
            return;
        }

        $template = file_get_contents($stubPath);
        $content  = str_replace(array_keys($replacements), array_values($replacements), $template);

        if (!file_exists(dirname($outputPath))) {
            mkdir(dirname($outputPath), 0777, true);
            chmod(dirname($outputPath), 0777);
        }

        if (!file_exists($outputPath)) {
            file_put_contents($outputPath, $content);
            chmod($outputPath, 0666);
            CLI::write("Created file: {$outputPath}", 'yellow');
        } else {
            CLI::write("File already exists, skipped:", 'red');
            CLI::write("    - {$outputPath}", 'red');
        }
    }

}
