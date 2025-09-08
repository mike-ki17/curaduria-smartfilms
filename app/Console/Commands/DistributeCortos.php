<?php
namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\DistributionService;

class DistributeCortos extends Command
{
    protected $signature = 'cortos:distribute {--category=}';
    protected $description = 'Distribuye cortos equitativamente entre curadores';

    public function __construct(private DistributionService $distributionService)
    {
        parent::__construct();
    }

    public function handle()
    {
        $categoryId = $this->option('category');
        
        try {
            $result = $this->distributionService->distributeCortos($categoryId);
            
            $this->info("✅ Distribución completada:");
            $this->line("   • Cortos distribuidos: {$result['distributed']}");
            $this->line("   • Curadores involucrados: {$result['curators']}");
            $this->line("   • Cortos por curador: {$result['cortos_per_curator']}");
            
            return Command::SUCCESS;
            
        } catch (\Exception $e) {
            $this->error("❌ Error: " . $e->getMessage());
            return Command::FAILURE;
        }
    }
}