<?php declare(strict_types=1);

namespace CoinsTest\Controller;

use CommonTest\AbstractHttpControllerTestCase;
use CoinsTest\CoinsTestTrait;

/**
 * Tests for COinS on digital object pages (optional module DigitalObject).
 */
class DigitalObjectControllerTest extends AbstractHttpControllerTestCase
{
    use CoinsTestTrait;

    /**
     * @var \DigitalObject\Api\Representation\DigitalObjectRepresentation[]
     */
    protected $digitalObjects = [];

    public function setUp(): void
    {
        parent::setUp();
        if (!$this->getApplication()->getServiceManager()->get('Omeka\ApiAdapterManager')->has('digital_objects')) {
            $this->markTestSkipped('Requires the module DigitalObject.');
        }
        $this->loginAdmin();
        $this->createSite();
        $this->createItems(1);
        // A digital object requires a file.
        $tempFileFactory = $this->getService('Omeka\File\TempFileFactory');
        for ($i = 0; $i < 2; $i++) {
            $tempFile = $tempFileFactory->build();
            file_put_contents($tempFile->getTempPath(), 'Some text.');
            $this->digitalObjects[] = $this->api()->create('digital_objects', [
                'ingest_tempfile' => $tempFile,
                'o:source' => 'notes.txt',
                'o:item' => ['o:id' => $this->items[0]->id()],
                'dcterms:title' => [[
                    'type' => 'literal',
                    'property_id' => 1,
                    '@value' => sprintf('Test digital object %d', $i),
                ]],
            ])->getContent();
            @unlink($tempFile->getTempPath());
        }
    }

    public function tearDown(): void
    {
        foreach ($this->digitalObjects as $digitalObject) {
            try {
                $this->api()->delete('digital_objects', $digitalObject->id());
            } catch (\Exception $e) {
            }
        }
        $this->digitalObjects = [];
        $this->cleanupResources();
        $this->logout();
        parent::tearDown();
    }

    public function testSiteShowContainsCoins(): void
    {
        $this->dispatch(sprintf('/s/%s/digital-object/%d', $this->site->slug(), $this->digitalObjects[0]->id()));
        $this->assertResponseStatusCode(200);
        $this->assertQueryCount('span.Z3988', 1);
        $this->assertStringContainsString('Test+digital+object+0', $this->getResponse()->getContent());
    }

    public function testAdminShowContainsCoins(): void
    {
        $this->dispatch('/admin/digital-object/' . $this->digitalObjects[0]->id());
        $this->assertResponseStatusCode(200);
        $this->assertQueryCount('span.Z3988', 1);
    }

    public function testAdminBrowseContainsCoins(): void
    {
        $this->dispatch('/admin/digital-object');
        $this->assertResponseStatusCode(200);
        $content = $this->getResponse()->getContent();
        $this->assertStringContainsString('Test+digital+object+0', $content);
        $this->assertStringContainsString('Test+digital+object+1', $content);
    }
}
