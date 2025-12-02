<?php

namespace App\Console\Commands;

use App\Jobs\SendSmsJob;
use App\Models\Billing;
use Carbon\Carbon;
use Illuminate\Console\Command;
use App\Models\SmsSetting;

class SendSmsDisconnectionNotice extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sms:disconnection_notice';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send sms notification to the client after 10 days of due date of billing';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $billings = Billing::whereHas('subscription', function ($query) {
            return $query->where('status', 'active');
        })
        ->where('status', 'unpaid')
        ->whereDate('due_date', Carbon::now()->subDays(10)->toDateString())
        ->where('branch_id', env('DEFAULT_BRANCH'))
        ->get();    

        $sms_setting    = SmsSetting::where('name', 'SMS_FOR_BILLING')->where('branch_id', env('DEFAULT_BRANCH'))->first();

        if($sms_setting->is_active){
            foreach ($billings as $billing) {
                if ($billing->subscription) {
                    if ($billing->subscription->user) {
                        if ($billing->subscription->user->mobile_number) {
                            if (env('APP_ENV') == 'production') {
                                switch ($billing->branch_id) {
                                    case 1:
                                        // TUBIGON
                                        $branchGcashName = "BRAIEL TAPDASAN";
                                        $branchGcash = "09505358971";
                                        $branchAddress = "Potohan,Tubigon";
                                        $branchAssistance = "09505358971";
                                        break;
                                    case 2:
                                        // SAN MIGUEL
                                        $branchGcashName = "Herbert Tapdasan";
                                        $branchGcash = "09070893883";
                                        $branchAddress = "Poblacion,SanMiguel";
                                        $branchAssistance = "09469336004";
                                        break;
                                    case 3:
                                        // TALIBON
                                        $branchGcashName = "GREG NIÑO ALADEN AUZA";
                                        $branchGcash = "09670140740";
                                        $branchAddress = "SanJose,Talibon";
                                        $branchAssistance = "09691112050";
                                        break;
                                    case 4:
                                        // GETAFE
                                        $branchGcashName = "JUREM MASAS";
                                        $branchGcash = "09260886074";
                                        $branchAddress = "Poblacion,Getafe";
                                        $branchAssistance = "09204839944";
                                        break;
                                    case 5:
                                        // CATIGBIAN
                                        $branchGcashName = "BRAIEL TAPDASAN";
                                        $branchGcash = "09505358971";
                                        $branchAddress = "Potohan,Tubigon";
                                        $branchAssistance = "09505358971";
                                        break;
                                    case 6:
                                        // CPG
                                        $branchGcashName = "VIA OCON";
                                        $branchGcash = "09550661490";
                                        $branchAddress = "SanJose,Pres.CPG";
                                        $branchAssistance = "09636551918";
                                        break;
                                    case 7:
                                        // MABINI
                                        $branchGcashName = "JOEY FELISILDA";
                                        $branchGcash = "09190692725";
                                        $branchAddress = "Poblacion2,Mabini";
                                        $branchAssistance = "09750380315";
                                        break;
                                    case 8:
                                        // CARMEN
                                        $branchGcashName = "Russel Dinoy";
                                        $branchGcash = "09101737965";
                                        $branchAddress = "PoblacionSur,Carmen";
                                        $branchAssistance = "09104626865";
                                        break;
                                    case 9:
                                        // Trinidad
                                        $branchGcashName = "Remberto Austria";
                                        $branchGcash = "09277305060";
                                        $branchAddress = "Poblacion,Trinidad";
                                        $branchAssistance = "09277305060";
                                        break;
                                    case 10:
                                        // Dauis
                                        $branchGcashName = "Mechelle Aparece";
                                        $branchGcash = "09097492028";
                                        $branchAddress = "Songculan,Dauis";
                                        $branchAssistance = "09097492028";
                                        break;
                                    case 11:
                                        // Dauis
                                        $branchGcashName = "Mechelle Aparece";
                                        $branchGcash = "09097492028";
                                        $branchAddress = "Songculan,Dauis";
                                        $branchAssistance = "09097492028";
                                        break;
                                    case 12:
                                        // Beunavista
                                        $branchGcashName = "Carlou Estoce ";
                                        $branchGcash = "09544408851";
                                        $branchAddress = "Cangawa,Buenavista";
                                        $branchAssistance = "09544408851";
                                        break;
                                    case 13:
                                        // Tagbilaran
                                        $branchGcashName = "June Ramon Duroy";
                                        $branchGcash = "09178918925";
                                        $branchAddress = "Poblacion2,Tagbilaran";
                                        $branchAssistance = "09705739580";
                                        break;
                                    case 14:
                                        // Corella
                                        $branchGcashName = "Francis Balaba";
                                        $branchGcash = "09307568567";
                                        $branchAddress = "Tanday,Corella";
                                        $branchAssistance = "09307568567";
                                        break;
                                    case 15:
                                        // Candijay
                                        $branchGcashName = "Claniel Cuñado";
                                        $branchGcash = "09708123241";
                                        $branchAddress = "Lungsodaan,Candijay";
                                        $branchAssistance = "09307568567";
                                        break;
                                    case 16:
                                        // Corella IS
                                        $branchGcashName = "Francis Balaba";
                                        $branchGcash = "09307568567";
                                        $branchAddress = "Tanday,Corella";
                                        $branchAssistance = "09307568567";
                                        break;
                                    case 17:
                                        // Calape
                                        $branchGcashName = "Frejie Mae Asoy";
                                        $branchGcash = "09305401449";
                                        $branchAddress = "Bentig,Calape";
                                        $branchAssistance = "09268670739";
                                        break;
                                    case 18:
                                        // Jagna
                                        $branchGcashName = "Frejie Mae Asoy";
                                        $branchGcash = "09305401449";
                                        $branchAddress = "Poblacion,Jagna";
                                        $branchAssistance = "09305401449";
                                        break;
                                    case 19:
                                        // Inabanga
                                        $branchGcashName = "Herbert Tapdasan";
                                        $branchGcash = "09070893883";
                                        $branchAddress = "Poblacion,Inabanga";
                                        $branchAssistance = "09505358971";
                                        break;
                                    case 20:
                                        // Maribojoc
                                        $branchGcashName = "Zenaido Torregosa";
                                        $branchGcash = "09125026510";
                                        $branchAddress = "Poblacion,Maribojoc";
                                        $branchAssistance = "09125026510";
                                        break;
                                    default:
                                        break;
                                }

                                $mobileNumber = $billing->subscription->user->mobile_number;
                                $fullname = $billing->subscription->user->name;
                                $name = strlen($fullname) > 25 ? substr($fullname, 0, 22) . '...' : $fullname;
                                $message = "Hi $name! Your account is suspended due to unpaid balance. Kindly settle your account or call $branchAssistance if already paid.";
                                $type = 'disconnection notice' ;

                                SendSmsJob::dispatch($mobileNumber, $message, $billing->id, $billing->user_id, $billing->subscription_id , $billing->branch_id ,$type, 'KZBU_BILL');
                            }
                        }
                    }
                }
            }
        }       
    }
}
