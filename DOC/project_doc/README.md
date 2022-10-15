
## IMS Forms Structure(View, Controller)

```
  Total Forms - 57
  Finished Forms - 49
  Not Done Forms - BO2, BO19, IA9, IR3, IR6, IR7, IR8, OI2
```

| formNo | Controller | Method | view |
| :- | :- |:- | :- |
| IC1 | FinanceController | `loanApproval` | finance.approvalForLoan |
| IC2 | FinanceController | `applyReinvestment` | finance.applyReinvestment |
| IC3 | FinanceController | `shareTransfer` | finance.shareTransfer |
| IC4 | FinanceController | `foreignCurrencyTransfer` | finance.foreignCurrencyTransfer |
| BO1 | MachineController | `applyMachineTaxException` | machine.applyMachineTaxException |
| BO2 | - | `-` | - |
| BO3 | AmendmentController | `proposalMachineAmend` | amendments.item.applyMachineAmend |
| BO4 | RawController | `applyInitialRawForm6` | machine.applyInitialRaw |
| BO5 | RawController | `applyAnnualRaw(5)` | machine.applyAnnualRaw |
| BO6 | RawController | `applyAnnualRaw(9)` | machine.applyAnnualRaw |
| BO7 | MachineController | `applyMachineWithInvoice` | machine.applyMachineInvoice |
| BO8 | AmendmentController | `approvedMachineAmend` | amendments.item.applyMachineAmend |
| BO9 | RawController | `applyRawWithInvoice` | machine.applyRawInvoice |
| BO10 | RawController | `applyRawWithInvoiceTax` | machine.applyRawInvoice |
| Bo11 | AmendmentController | `rawAmendTaxExempt` | amendments.item.applyRawAmend |
| BO12 | AmendmentController | `rawAmendTax` | amendments.item.applyRawAmend |
| BO13 | RawController | `applyFinishedGood` | export.applyFinishedGood |
| BO14 | MachineController | `applyRepairAndReturn` | export.applyRepairAndReturn |
| BO15 | AmendmentController | `invoiceAmend` | amendments.item.invoiceAmend |
| BO16 | LabourApplicationController | `applyLabour` | labour.applyLabours |
| BO17 | ApplicationDetailLabourIncreaseController | `index` | labour.increaseNewEmployees |
| BO18 | InspectionController | `applyCommercialDate` | inspection.applyCommercialDate |
| BO19 | - | `-` | - |
| BO20 | InspectionController | `constructionPeriodRenew` | inspection.constructionPeriodRenew |
| BO21 | InspectionController | `constructionPeriod` | constructionPeriodExtension |
| BO22 | AmendmentController | `investmentCapital` | amendments.capital.investmentCapitalChange |
| BO23 | AmendmentController | `changeLocationofInv` | amendments.land.changeLocationofInv |
| BO24 | FinanceController | `investmentPlanChange` | finance.changeInvestmentPlan |
| BO25 | AmendmentController | `amendProduct` | amendments.item.amendProduct |
| BO26 | AmendmentController | `changeTypeofBusiness` | permitAmend.changeTypeofBusiness |
| BO27 | AmendmentController | `changeBusinessSystem` | amendments.item.changeBusinessSystem |
| BO28 | AmendmentController | `saleRatioAmendForm` | amendments.changeSaleRatioAmend |
| BO29 | MachineController | `applyReturnMachine` | import.applyReturnMachine |
| BO30 | RawController | `applyReturnRaw` | import.applyReturnRaw |
| BO31 | MachineController | `applyReexportMachine` | export.applyMachineReexport |
| BO32 | RawController | `applyReexportRaw` | export.applyRawReexport |
| BO33 | MachineController | `applyMachineDrawbackTI` | import.applyMachineDrawbackTI |
| BO34 | MachineController | `exportMachineDrawbackTI` | export.exportMachineDrawTI |
| IA1 | FinanceController | `amendContract` | finance.amendContract |
| IA2 | FinanceController | `landLeaseContract` | finance.landLeaseContract |
| IA3 | AmendmentController | `increaseInvestmentPeriod` | permitAmend.increaseInvestmentPeriod |
| IA4 | AmendmentController | `formofInvestmentForm` | permitAmend.changeFormofInvestment |
| IA5 | AmendmentController | `foreignCapital` | amendments.capital.foreignCapitalExtend |
| IA6 | AmendmentController | `InvestorAmendForm` | permitAmend.changeInvestorProfile |
| IA7 | AmendmentController | `ParentAmendForm` | permitAmend.changeParentCompanyName |
| IA8 | AmendmentController | `CompanyAmendForm` | permitAmend.changeCompanyName |
| IA9 | - | `-` | - |
| IR1 | AppointedLabourOpeningController | `index` | labour.appointedEmployees |
| IR2 | FinanceController | `subLeaseLandShow` | finance.subLeaseLandShow|
| IR3 | - | `-` | - |
| IR4 | ReportingController | `quarterlyReportList` | quarterlyReportList |
| IR5 | ReportingController | `annualReportList` | annualReportList |
| IR6 | - | `-` | - |
| IR7 | - | `-` | - |
| IR8 | - | `-` | - |
| OI1 | InspectionController | `temporaryStopEnterprise` | inspection.temporaryStopEnterprise |
| OI2 | - | `-` | - |


```
  IMS Data Dictionary
```
## IC1
- application_heads
- amend_attachments
- attachments
- loan_approvals
- loan_approval_histories

## IC2
- application_heads
- amend_attachments
- app_detail_reinvestment_amounts

## IC3
- application_heads
- amend_attachments
- attachments
- share_transfers
- share_transfer_histories

## IC4
- application_heads
- amend_attachments
- foreign_currency_transfers
- budget_information
- fund_repatriation_information

## BO1
- application_heads
- approved_propsal_machines
- proposal_machine_edit_histories
- item_attaches

## BO2
**Form's not done yet!**

## BO3
- application_heads
- application_detail_machine_amends
- amend_balance_amts
- machine_amend_histories
- mic_approve_letters
- item_attaches

## BO4
- application_heads
- application_detail_initial_raws
- invoices
- item_attaches

## BO5
- application_heads
- app_detail_annual_raw_products
- application_detail_annual_raw_form6s
- item_attaches
- specific_product_histories
- app_detail_annual_raw_balances

## BO6
- application_heads
- app_detail_annual_raw_products
- application_detail_annual_raw_form6s
- item_attaches
- specific_product_histories
- app_detail_annual_raw_balances

## BO7
- application_heads
- application_detail_machines
- mic_approve_letters
- invoices
- item_attaches

## BO8
- application_heads
- application_detail_machine_amends
- amend_balance_amts
- machine_amend_histories
- mic_approve_letters
- item_attaches

## BO9
- application_heads
- application_detail_raws
- mic_approve_letters
- invoices
- item_attaches

## BO10
- application_heads
- application_detail_raws
- mic_approve_letters
- invoices
- item_attaches

## BO11
- application_heads
- app_detail_raw_amends
- app_detail_raw_amend_histories
- amend_balance_amts
- mic_approve_letters
- item_attaches

## BO12
- application_heads
- app_detail_raw_amends
- app_detail_raw_amend_histories
- amend_balance_amts
- mic_approve_letters
- item_attaches

## BO13
- application_heads
- application_detail_finished_goods
- apply_item_data
- invoices
- item_attaches

## BO14
- application_heads
- application_detail_return_and_repair
- invoices
- mic_approve_letters
- item_attaches

## BO15
- application_heads
- application_detail_invoice_amends
- invoice_amend_histories
- mic_approve_letters
- item_attaches

## BO16
- application_heads
- application_detail_labour_drafts
- application-detail_labour
- education_drafts
- education

## BO17
- application_heads
- detail_labour_increase_drafts
- application_detail_labour_increases
- labour_increase_attachments
- attachments

## BO18
- application_heads
- amend_attachments
- app_detail_commercial_dates

## BO19
- application_heads

## BO20
- application_heads
- amend_attachments
- construction_period_renew
- construction_period_renew_histories

## BO21
- application_heads
- amend_attachments
- construction_period_extend
- construction_period_extend_histories

## BO22
- application_heads
- amend_attachments
- investment_capital_changes
- investment_capital_change_histories
- other_investment_plan_changes
- other_investment_plan_changes_histories

## BO23
- application_heads
- amend_attachments
- change_locationof_inv_amend_histories
- change_buildingof_locations
- app_detail_change_locationof_invs
- permit_land_news
- permit_land_olds

## BO24
- application_heads
- amend_attachments
- investment_plan_changes
- investment_plan_changes_histories
- other_investment_plan_changes
- other_investment_plan_changes_histories

## BO25
- application_heads
- product_amend_histories
- app_detail_product_amends
- app_detail_product_amend_increase_raws
- ask_questions
- item_attaches

## BO26
- application_heads
- amend_attachments
- product_amend_histories
- app_detail_product_amends
- app_detail_typeof_business_amends
- typeof_business_amends_histories
- app-app_detail_product_amend_increase_raws
- ask_questions

## BO27
- application_heads
- amend_attachments
- change_business_system_histories
- app_detail_change_business_systems
- product_sale_ratio_histories

## BO28
- application_heads
- amend_attachments
- sale_ratio_amendments
- sale_ratio_amendment_histories

## BO29
- application_heads
- app_detail_return_machines
- mic_approve_letters
- invoices
- item_attaches

## BO30
- application_heads
- application_detail_return_raws
- mic_approve_letters
- invoices
- item_attaches

## BO31
- application_heads
- application_detail_reexport_machines
- mic_approve_letters
- invoices
- item_attaches

## BO32
- application_heads
- application_detail_reexport_raws
- mic_approve_letters
- invoices
- item_attaches

## BO33
- application_heads
- approved_propsal_machines
- item_attaches

## BO34
- application_heads
- drawback_t_i_exports
- mic_approve_letters
- invoices
- item_attaches

## IA1
- application_heads
- amend_attachments
- app_detail_amend_contracts

## IA2
- application_heads
- amend_attachments
- app_detail_amend_contracts
- land_lease_contract_histories

## IA3
- application_heads
- amend_attachments
- app_detail_increase_inv_periods
- increase_inv_periods_amend_histories

## IA4
- application_heads
- amend_attachments
- ask_questions
- investment_form_amendments
- investment_form_amendment_histories

## IA5
- application_heads
- amend_attachments
- attachments
- foreign_capital_brought_extends
- foreign_capital_brought_extend_histories

## IA6
- application_heads
- amend_attachments
- investor_amendments
- investor_amendment_histories


## IA7
- application_heads
- amend_attachments
- ask_questions
- parent_company_amendments
- parent_company_amendment_histories

## IA8
- application_heads
- amend_attachments
- ask_questions
- company_amendments
- company_amendment_histories

## IA9
**Form's not done yet!**

## IR1
- appointed_labour_opening
- application_detail_labours

## IR2
- sub_lease_land_reports

## IR3
**Form's not done yet!**

## IR4
- quartely_report_products
- quartely_report_insurance
- quartely_period_attachments
- quartely_period_loans
- quartely_period_capital_in_cash
- quartely_report_periods
- quartely_report_local_employees
- quartely_report_shareholders

## IR5
- annual_reports
- proposal_annual_equity
- fiscal_year_annual_equity
- total_annual_equity
- annual_report_loan_info
- construction_receipts
- hotel_tourism_receipts
- cost_of_operations
- agriculture_oil_and_gas_productions
- electricity_productions
- man_powers
- financial_positions

## IR6
**Form's not done yet!**

## IR7
**Form's not done yet!**

## IR8
**Form's not done yet!**

## OI1
- application_heads
- amend_attachments
- app_detail_stop_enterprises

## OI2
**Form's not done yet!**




