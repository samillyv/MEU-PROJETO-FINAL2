<?php

use Application\Bootstrap;
use Doctrine\ORM\Tools\SchemaTool;

require __DIR__ . '/../../../../vendor/autoload.php';

// Carrega as configs do doctrine.local.php
$config = require __DIR__ . '/../../../../config/autoload/doctrine.local.php';

// Cria o EntityManager usando seu Bootstrap
$entityManager = Bootstrap::createEntityManager($config);

// Obtém todas as metadata (entidades)
$metadata = $entityManager->getMetadataFactory()->getAllMetadata();

if (empty($metadata)) {
    echo "⚠ Nenhuma entidade encontrada. Verifique o path no doctrine.local.php.\n";
    exit(1);
}

// Ferramenta de schema do Doctrine
$schemaTool = new SchemaTool($entityManager);

try {
    // updateSchema cria tabelas se não existirem e atualiza se houver mudanças
    $schemaTool->updateSchema($metadata);
    echo "✅ Tabelas criadas/atualizadas com sucesso!\n";
} catch (Exception $e) {
    echo "❌ Erro ao criar/atualizar tabelas: " . $e->getMessage() . "\n";
    exit(1);
}
