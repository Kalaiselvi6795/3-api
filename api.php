We need an experienced developer to integrate our clients ERP system with their WooCommerce store.

We need the following calls to be made on a cron job:

Request stock and update WooCommerce products
Request price and update WooCommerce products
Submit orders from WooCommerce to the ERP system

We have all the API documentation, endpoints and credentials but need a developer to configure and schedule.

We expect the ideal candidate to be fluent in English and the hired candidate must be able to attend a video call, with a good internet connection/audio and validate their experience by connecting to three APIs using postman.

We are an agency and for the right candidate there is an opportunity to work ongoing with our team.

Please send your proposals and you availability for a call.

Please send your proposals.
-----------------------------
https://woocommerce.com/document/woocommerce-rest-api/
https://packagist.org/packages/automattic/woocommerce
https://www.youtube.com/watch?v=b9X7FB4o0L4
https://www.youtube.com/watch?v=N4TdweAbi9s

https://www.youtube.com/watch?v=b9X7FB4o0L4 - good
https://simongondeck.com/how-to-use-woocommerce-api/
=============================================
The three endpoints to connect to are:

1:-IQ_API_Submit_Document_Sales_Order
2:-IQ_API_Request_Stock_Attributes
3:-IQ_API_Submit_Stock_Attributes
4:-IQ_API_Submit_Document_Sales_Order 


https://sktimtafhs6ytx7f4xnq.kerridgecs.online/IQRetailRestAPI/v1/IQ_API_Query_Exports

Example call above


"IQ_Company_Number": "001",
"IQ_Terminal_Number": 1,
"IQ_User_Number": 7,
"IQ_User_Password": "902BA3CDA1883801594B6E1B452790CC53948FDA"

passphrase can be left empty

Can you show that you can connect to the three APIs above in postman?
--------------------
adhuladhan connect panuradhuku

company details kuduthurukan

adhula vachu connect panunga

https://sktimtafhs6ytx7f4xnq.kerridgecs.online/IQRetailRestAPI/v1/IQ_API_Query_Exports/get?var={001}}


document la irukume base URL

andha company details along with pass vachu panuna dhan crt ah varum

ilana general dhan varum

particular company base dhan API work agum
======================
All using post method

IQ_API_Request_Document_Sales_Order
https://sktimtafhs6ytx7f4xnq.kerridgecs.online/IQRetailRestAPI/v1/IQ_API_Request_Document_Sales_Order
{ "IQ_API": { "IQ_API_Request_Document_Sales_Order": { "IQ_Company_Number":"001", "IQ_Terminal_Number":1, "IQ_User_Number":7, "IQ_User_Password":"902BA3CDA1883801594B6E1B452790CC53948FDA", "IQ_Partner_Passphrase":"" } } }

IQ_API_Request_Stock_Attributes

https://sktimtafhs6ytx7f4xnq.kerridgecs.online/IQRetailRestAPI/v1/IQ_API_Request_Stock_Attributes
{ "IQ_API": { "IQ_API_Request_Stock": { "IQ_Company_Number":"001", "IQ_Terminal_Number":1, "IQ_User_Number":7, "IQ_User_Password":"902BA3CDA1883801594B6E1B452790CC53948FDA", "IQ_Partner_Passphrase":"" } } }


https://sktimtafhs6ytx7f4xnq.kerridgecs.online/IQRetailRestAPI/v1/IQ_API_Request_Stock_Attributes
taking too much of time and its returning Gateway Time-out
===================
When use as per your example, you are requesting ALL stock items.

Depending on the number of items, it could create a timeout error (depending on the hardware / services inbetween yourselves and us).

I would suggest you consider the filtering of paging options.

Examples:

Filtering: Text Filtering 

{
    "IQ_API":{



        "IQ_API_Request_Stock":{



            "IQ_Company_Number":"{{IQ_Company_Number}}",
            "IQ_Terminal_Number":{{IQ_Terminal_Number}},
            "IQ_User_Number":{{IQ_User_Number}},
            "IQ_User_Password":"{{IQ_User_Password}}",
            "IQ_Partner_Passphrase":"{{IQ_Partner_Passphrase}}",
            "Filter_Type": "EAPIFilter_TEXT",
            "Text_Filter": "Code like '%002%'"
        }
    }
}

Using text filters will make use of our native field names. I can assist with filters should you require.
If you using the JSON / XML filter types (in our supporting (somewhat aged documentation), you can use “pretty names”.

https://www.dropbox.com/sh/u86m1iwqf00fx9v/AADOlmbBsgAAz6kLnguxcYZqa?dl=0

Link above is for supporting docs, incase you have not received this before.

Paging:

using the below will return you a record_id in the response.
You can use this number for the next offset.

{
    "IQ_API": {
        "IQ_API_Request_Debtor": {
            "IQ_Company_Number": "{{IQ_Company_Number}}",
            "IQ_Terminal_Number": {{IQ_Terminal_Number}},
            "IQ_User_Number": {{IQ_User_Number}},
            "IQ_User_Password": "{{IQ_User_Password}}",
            "IQ_Partner_Passphrase": "{{IQ_Partner_Passphrase}}",
            "record_limit": 50,
            "record_Offset": 0
        }
    }
}

=======================
https://sktimtafhs6ytx7f4xnq.kerridgecs.online/IQRetailRestAPI/v1/IQ_API_Request_Document_Sales_Order
{ "IQ_API": { "IQ_API_Request_Document_Sales_Order": { "IQ_Company_Number":"001", "IQ_Terminal_Number":1, "IQ_User_Number":7, "IQ_User_Password":"902BA3CDA1883801594B6E1B452790CC53948FDA", "IQ_Partner_Passphrase":"","record_limit": 50,  "record_Offset": 0 } } }


https://sktimtafhs6ytx7f4xnq.kerridgecs.online/IQRetailRestAPI/v1/IQ_API_Request_Stock_Attributes
{ "IQ_API": { "IQ_API_Request_Stock": { "IQ_Company_Number":"001", "IQ_Terminal_Number":1, "IQ_User_Number":7, "IQ_User_Password":"902BA3CDA1883801594B6E1B452790CC53948FDA", "IQ_Partner_Passphrase":"","record_limit": 50,  "record_Offset": 0  } } }


https://sktimtafhs6ytx7f4xnq.kerridgecs.online/IQRetailRestAPI/v1/IQ_API_Submit_Stock_Attributes


<?xml version="1.0" encoding="utf-16"?> <IQ_API>
<IQ_API_Submit_Stock>
<IQ_Company_Number>001</IQ_Company_Number> <IQ_Terminal_Number>1</IQ_Terminal_Number>
<IQ_User_Number>7</IQ_User_Number>
<IQ_User_Password>902BA3CDA1883801594B6E1B452790CC53948FDA</IQ_User_Password>
<IQ_Partner_Passphrase></IQ_Partner_Passphrase>
<IQ_Submit_Data /> <IQ_Overrides> <IQ_Import_Data_Error>imeDuplicateCode</IQ_Import_Data_Error> <IQ_Overrides>
</IQ_API_Submit_Stock> </IQ_API>


<?xml version="1.0" encoding="utf-16"?>
<IQ_API>
 <IQ_API_Submit_Stock>
 <IQ_Company_Number>001</IQ_Company_Number>
 <IQ_Terminal_Number>1</IQ_Terminal_Number>
 <IQ_User_Number>7</IQ_User_Number>
 <IQ_User_Password>902BA3CDA1883801594B6E1B452790CC53948FDA</IQ_User_Password>
 <IQ_Partner_Passphrase></IQ_Partner_Passphrase>
 <IQ_Submit_Data />
 <IQ_Overrides>
 <IQ_Import_Data_Error>imeDuplicateCode</IQ_Import_Data_Error>
 <IQ_Overrides>
 </IQ_API_Submit_Stock>
</IQ_API>

need to send like this
but inside IQ_Submit_Data  need to send <IQ_Root_XML>
    ===================

<?xml version="1.0" encoding="UTF-8"?>
<IQ_API_Result>
    <IQ_API_Error>
        <IQ_Error_Code>0</IQ_Error_Code>
    </IQ_API_Error>
    <iq_page_data>
        <next_offset>2</next_offset>
        <record_count>1</record_count>
    </iq_page_data>
    <IQ_API_Result_Data>
        <IQ_Root_XML>
            <IQ_Identification_Info>
                <Company_Store_ID>1</Company_Store_ID>
                <Company_Code>001</Company_Code>
                <Company_Name>Skuma Timba Ltd</Company_Name>
                <Company_Address1>Grange Lane North</Company_Address1>
                <Company_Address2>Scunthorpe</Company_Address2>
                <Company_Address3>North Lincolnshire</Company_Address3>
                <Company_Address4>United Kingdom</Company_Address4>
                <Company_Telephone1>01724 844441</Company_Telephone1>
                <Company_Telephone2/>
                <Company_Fax/>
                <mailto:company_email>enquiries@skumatimber.co.uk</Company_Email>
                <Company_Tax>916382124</Company_Tax>
                <Company_Registration_Number>06176953</Company_Registration_Number>
                <Company_Customs_Code/>
            </IQ_Identification_Info>
            <Stock>
                <Stock_Code>CARRIAGE</Stock_Code>
                <Barcode/>
                <Multiple_Barcodes/>
                <General_Code/>
                <Description>CARRIAGE CHARGE</Description>
                <Alternative_Description>CARRIAGE CHARGE</Alternative_Description>
                <Major_Department>CHAR</Major_Department>
                <Minor_Department/>
                <Category/>
                <Range/>
                <Item_Category>Non Stock Item</Item_Category>
                <Use_Fixed_Cost>False</Use_Fixed_Cost>
                <Cost_As_Percentage_Of_Sell_Price>0</Cost_As_Percentage_Of_Sell_Price>
                <Pack_Size>0</Pack_Size>
                <Pack_Description/>
                <Bin_Location/>
                <DATE_LastMoved>1899-12-30</DATE_LastMoved>
                <DATE_LastPurchased>1899-12-30</DATE_LastPurchased>
                <DATE_LastSold>1899-12-30</DATE_LastSold>
                <Date_LastTransferred>1899-12-30</Date_LastTransferred>
                <Previous_SellingPrice>5</Previous_SellingPrice>
                <Previous_SellingPrice_Date>2022-09-08</Previous_SellingPrice_Date>
                <Is_Sell_Price_Inclusive>False</Is_Sell_Price_Inclusive>
                <Sell_Prices>
                    <Sell_Price>
                        <Index>1</Index>
                        <Inclusive>6</Inclusive>
                        <Exclusive>5</Exclusive>
                    </Sell_Price>
                    <Sell_Price>
                        <Index>2</Index>
                        <Inclusive>6</Inclusive>
                        <Exclusive>5</Exclusive>
                    </Sell_Price>
                    <Sell_Price>
                        <Index>3</Index>
                        <Inclusive>6</Inclusive>
                        <Exclusive>5</Exclusive>
                    </Sell_Price>
                    <Sell_Price>
                        <Index>4</Index>
                        <Inclusive>0</Inclusive>
                        <Exclusive>0</Exclusive>
                    </Sell_Price>
                    <Sell_Price>
                        <Index>5</Index>
                        <Inclusive>0</Inclusive>
                        <Exclusive>0</Exclusive>
                    </Sell_Price>
                    <Sell_Price>
                        <Index>6</Index>
                        <Inclusive>0</Inclusive>
                        <Exclusive>0</Exclusive>
                    </Sell_Price>
                    <Sell_Price>
                        <Index>7</Index>
                        <Inclusive>0</Inclusive>
                        <Exclusive>0</Exclusive>
                    </Sell_Price>
                    <Sell_Price>
                        <Index>8</Index>
                        <Inclusive>0</Inclusive>
                        <Exclusive>0</Exclusive>
                    </Sell_Price>
                    <Sell_Price>
                        <Index>9</Index>
                        <Inclusive>0</Inclusive>
                        <Exclusive>0</Exclusive>
                    </Sell_Price>
                    <Sell_Price>
                        <Index>10</Index>
                        <Inclusive>0</Inclusive>
                        <Exclusive>0</Exclusive>
                    </Sell_Price>
                </Sell_Prices>
                <LayBye_Onhand>0</LayBye_Onhand>
                <Average_Cost>0</Average_Cost>
                <Latest_Cost>0</Latest_Cost>
                <Base_Cost>0</Base_Cost>
                <Previous_Cost>0</Previous_Cost>
                <Highest_Cost>0</Highest_Cost>
                <Minimum_Level>0</Minimum_Level>
                <Maximum_Level>0</Maximum_Level>
                <ReOrder_Level>0</ReOrder_Level>
                <ReOrder_Quantity>0</ReOrder_Quantity>
                <Store_Serial_Numbers>False</Store_Serial_Numbers>
                <Sales_Order>0</Sales_Order>
                <Purchase_Order>0</Purchase_Order>
                <Transfer_Requests>0</Transfer_Requests>
                <Transfer_Requests_Out>0</Transfer_Requests_Out>
                <Vat_Rate>Normal Vat</Vat_Rate>
                <Label_Quantity>0</Label_Quantity>
                <Auto_Calculation_On>Average Cost</Auto_Calculation_On>
                <Markup_Cost_To_Use>Average Cost</Markup_Cost_To_Use>
                <Reporting_Item/>
                <Reporting_Factor>0</Reporting_Factor>
                <Modules_Onhold/>
                <Web_Item>False</Web_Item>
                <Regular_Supplier>SKUMA</Regular_Supplier>
                <MDR_Supplier_ID/>
                <Suppliers/>
                <Supplier_Item_Code/>
                <Style/>
                <Colour_Number>0</Colour_Number>
                <Size_Number>0</Size_Number>
                <New_Prices>
                    <New_Price>0</New_Price>
                    <New_Price>0</New_Price>
                    <New_Price>0</New_Price>
                    <New_Price>0</New_Price>
                    <New_Price>0</New_Price>
                    <New_Price>0</New_Price>
                    <New_Price>0</New_Price>
                    <New_Price>0</New_Price>
                    <New_Price>0</New_Price>
                    <New_Price>0</New_Price>
                </New_Prices>
                <Work_In_Progress_Quantity>0</Work_In_Progress_Quantity>
                <Extended_Description/>
                <Notes/>
                <Picture/>
                <Picture_Name/>
                <Created>2022-07-31 13:52:53</Created>
                <Modified>2022-09-08 08:57:44</Modified>
                <Cashier>1</Cashier>
                <Boxes>0</Boxes>
                <Maximum_Discount>0</Maximum_Discount>
                <Is_Section7_Exempt>False</Is_Section7_Exempt>
                <Disallow_Decimals>False</Disallow_Decimals>
                <Unit_Of_Measure>Units</Unit_Of_Measure>
                <Line_Colour_Type>0</Line_Colour_Type>
                <Is_Scale_Item>False</Is_Scale_Item>
                <Status/>
                <Ordering_Method>Normal</Ordering_Method>
                <Order_Formula_Number>-1</Order_Formula_Number>
                <Override_GRV_Labels>False</Override_GRV_Labels>
                <Override_GRV_Label_Quantity>0</Override_GRV_Label_Quantity>
                <ABC_Classification/>
                <ABC_Classification_GP_Percentage>0</ABC_Classification_GP_Percentage>
                <Onhand>0</Onhand>
                <Onhand_Available>0</Onhand_Available>
                <Discount_In_Modules>
                    <Discount_In_Module>Credit Notes</Discount_In_Module>
                    <Discount_In_Module>Goods Receiving</Discount_In_Module>
                    <Discount_In_Module>Invoices and/or Recurring Charges</Discount_In_Module>
                    <Discount_In_Module>Job Cards</Discount_In_Module>
                    <Discount_In_Module>Point of Sale</Discount_In_Module>
                    <Discount_In_Module>Purchase Orders</Discount_In_Module>
                    <Discount_In_Module>Quotes</Discount_In_Module>
                    <Discount_In_Module>Returns</Discount_In_Module>
                    <Discount_In_Module>Sales Orders</Discount_In_Module>
                </Discount_In_Modules>
                <Shelf_Life>0</Shelf_Life>
                <Last_Stock_Take>1899-12-30</Last_Stock_Take>
                <Document_Source>0</Document_Source>
                <Enable_Associated_Items>0</Enable_Associated_Items>
                <Exclude_GRV_Extra>False</Exclude_GRV_Extra>
                <Exclude_Selling_Value>0</Exclude_Selling_Value>
                <Is_Batch_Control>False</Is_Batch_Control>
                <Default_Line_Sales_Representative>0</Default_Line_Sales_Representative>
            </Stock>
        </IQ_Root_XML>
    </IQ_API_Result_Data>
</IQ_API_Result>
=================
I have run like this

{
  "IQ_API": {
    "IQ_API_Submit_Stock": {
      "IQ_Company_Number": "001",
      "IQ_Terminal_Number": 1,
      "IQ_User_Number": 7,
      "IQ_User_Password": "902BA3CDA1883801594B6E1B452790CC53948FDA",
      "IQ_Partner_Passphrase": "",
      "IQ_Submit_Data": {
        "iq_root_json": {
          "iq_identification_info": {
            "company_store_id": "1",
            "company_code": "001",
            "company_name": "Skuma Timba Ltd",
            "company_address1": "Grange Lane North",
            "company_address2": "Scunthorpe",
            "company_address3": "North Lincolnshire",
            "company_address4": "United Kingdom",
            "company_telephone1": "01724 844441",
            "company_telephone2": "",
            "company_fax": "",
            "company_email": "mailto:enquiries@skumatimber.co.uk",
            "company_tax": "916382124",
            "company_registration_Number": "06176953",
            "company_customs_Code": ""
          },
          "stock_master": [
                {
                    "export_class": "Stock",
                    "stock_code": "CARRIAGE",
                    "barcode": "",
                    "multiple_barcodes": [],
                    "general_code": "",
                    "description": "CARRIAGE CHARGE",
                    "alternative_description": "CARRIAGE CHARGE",
                    "major_department": "CHAR",
                    "minor_department": "",
                    "category": "",
                    "range": "",
                    "item_category": "Non Stock Item",
                    "use_fixed_cost": false,
                    "cost_as_percentage_of_sell_price": 0,
                    "pack_size": 0,
                    "pack_description": "",
                    "bin_location": "",
                    "date_lastmoved": "1899-12-30",
                    "date_lastpurchased": "1899-12-30",
                    "date_lastsold": "1899-12-30",
                    "date_lasttransferred": "1899-12-30",
                    "previous_sellingprice": 5,
                    "previous_sellingprice_date": "2022-09-08",
                    "is_sell_price_inclusive": false,
                    "sell_prices": [
                        {
                            "index": 1,
                            "inclusive": 6,
                            "exclusive": 5
                        },
                        {
                            "index": 2,
                            "inclusive": 6,
                            "exclusive": 5
                        },
                        {
                            "index": 3,
                            "inclusive": 6,
                            "exclusive": 5
                        },
                        {
                            "index": 4,
                            "inclusive": 0,
                            "exclusive": 0
                        },
                        {
                            "index": 5,
                            "inclusive": 0,
                            "exclusive": 0
                        },
                        {
                            "index": 6,
                            "inclusive": 0,
                            "exclusive": 0
                        },
                        {
                            "index": 7,
                            "inclusive": 0,
                            "exclusive": 0
                        },
                        {
                            "index": 8,
                            "inclusive": 0,
                            "exclusive": 0
                        },
                        {
                            "index": 9,
                            "inclusive": 0,
                            "exclusive": 0
                        },
                        {
                            "index": 10,
                            "inclusive": 0,
                            "exclusive": 0
                        }
                    ],
                    "laybye_onhand": 0,
                    "average_cost": 0,
                    "latest_cost": 0,
                    "base_cost": 0,
                    "previous_cost": 0,
                    "highest_cost": 0,
                    "minimum_level": 0,
                    "maximum_level": 0,
                    "reorder_level": 0,
                    "reorder_quantity": 0,
                    "store_serial_numbers": false,
                    "sales_order": 0,
                    "purchase_order": 0,
                    "transfer_requests": 0,
                    "transfer_requests_out": 0,
                    "vat_rate": "Normal Vat",
                    "label_quantity": 0,
                    "auto_calculation_on": "Average Cost",
                    "markup_cost_to_use": "Average Cost",
                    "reporting_item": "",
                    "reporting_factor": 0,
                    "modules_onhold": [],
                    "web_item": false,
                    "regular_supplier": "SKUMA",
                    "mdr_supplier_id": "",
                    "suppliers": [],
                    "supplier_item_code": "",
                    "style": "",
                    "colour_number": 0,
                    "size_number": 0,
                    "new_prices": [
                        0,
                        0,
                        0,
                        0,
                        0,
                        0,
                        0,
                        0,
                        0,
                        0
                    ],
                    "work_in_progress_quantity": 0,
                    "extended_description": "",
                    "notes": "",
                    "picture": "",
                    "picture_name": "",
                    "created": "2022-07-31 13:52:53",
                    "modified": "2022-09-08 08:57:44",
                    "cashier": 1,
                    "boxes": 0,
                    "maximum_discount": 0,
                    "is_section7_exempt": false,
                    "disallow_decimals": false,
                    "unit_of_measure": "Units",
                    "line_colour_type": 0,
                    "is_scale_item": false,
                    "status": "",
                    "ordering_method": "Normal",
                    "order_formula_number": -1,
                    "override_grv_labels": false,
                    "override_grv_label_quantity": 0,
                    "abc_classification": "",
                    "abc_classification_gp_percentage": 0,
                    "onhand": 0,
                    "onhand_available": 0,
                    "discount_in_modules": [
                        "Credit Notes",
                        "Goods Receiving",
                        "Invoices and/or Recurring Charges",
                        "Job Cards",
                        "Point of Sale",
                        "Purchase Orders",
                        "Quotes",
                        "Returns",
                        "Sales Orders"
                    ],
                    "shelf_life": 0,
                    "last_stock_take": "1899-12-30",
                    "document_source": 0,
                    "enable_associated_items": 0,
                    "exclude_grv_extra": false,
                    "exclude_selling_value": 0,
                    "is_batch_control": false,
                    "default_line_sales_representative": 0
                }
            ]
        }
      },
      "record_limit": 200,
      "record_Offset": 0,
      "IQ_Overrides": ""
    }
  }
}

==============================
i got this output

{
    "iq_api_error": [
        {
            "iq_error_code": 9,
            "iq_error_description": "Error Processing Submission Data. Refer [IQ_Error_Extended_Data]",
            "iq_error_data": {
                "iq_error_data_items": [
                    {
                        "iq_error_code": 9,
                        "iq_error_description": "Error Processing Submission Data. Refer [IQ_Error_Extended_Data]",
                        "iq_error_extended_data": {
                            "iq_root_json": {
                                "error_data": [
                                    {
                                        "export_class": "Stock",
                                        "errors": [
                                            {
                                                "error_code": 13,
                                                "error_description": "Duplicate Stock Code in Stock Master - CARRIAGE"
                                            }
                                        ],
                                        "stock_code": "CARRIAGE",
                                        "barcode": "",
                                        "multiple_barcodes": [],
                                        "general_code": "",
                                        "description": "CARRIAGE CHARGE",
                                        "alternative_description": "CARRIAGE CHARGE",
                                        "major_department": "CHAR",
                                        "minor_department": "",
                                        "category": "",
                                        "range": "",
                                        "item_category": "Non Stock Item",
                                        "use_fixed_cost": false,
                                        "cost_as_percentage_of_sell_price": 0,
                                        "pack_size": 0,
                                        "pack_description": "",
                                        "bin_location": "",
                                        "date_lastmoved": "1899-12-30",
                                        "date_lastpurchased": "1899-12-30",
                                        "date_lastsold": "1899-12-30",
                                        "date_lasttransferred": "1899-12-30",
                                        "previous_sellingprice": 5,
                                        "previous_sellingprice_date": "2022-09-08",
                                        "is_sell_price_inclusive": false,
                                        "sell_prices": [
                                            {
                                                "index": 1,
                                                "inclusive": 6,
                                                "exclusive": 5
                                            },
                                            {
                                                "index": 2,
                                                "inclusive": 6,
                                                "exclusive": 5
                                            },
                                            {
                                                "index": 3,
                                                "inclusive": 6,
                                                "exclusive": 5
                                            },
                                            {
                                                "index": 4,
                                                "inclusive": 0,
                                                "exclusive": 0
                                            },
                                            {
                                                "index": 5,
                                                "inclusive": 0,
                                                "exclusive": 0
                                            },
                                            {
                                                "index": 6,
                                                "inclusive": 0,
                                                "exclusive": 0
                                            },
                                            {
                                                "index": 7,
                                                "inclusive": 0,
                                                "exclusive": 0
                                            },
                                            {
                                                "index": 8,
                                                "inclusive": 0,
                                                "exclusive": 0
                                            },
                                            {
                                                "index": 9,
                                                "inclusive": 0,
                                                "exclusive": 0
                                            },
                                            {
                                                "index": 10,
                                                "inclusive": 0,
                                                "exclusive": 0
                                            }
                                        ],
                                        "laybye_onhand": 0,
                                        "average_cost": 0,
                                        "latest_cost": 0,
                                        "base_cost": 0,
                                        "previous_cost": 0,
                                        "highest_cost": 0,
                                        "minimum_level": 0,
                                        "maximum_level": 0,
                                        "reorder_level": 0,
                                        "reorder_quantity": 0,
                                        "store_serial_numbers": false,
                                        "sales_order": 0,
                                        "purchase_order": 0,
                                        "transfer_requests": 0,
                                        "transfer_requests_out": 0,
                                        "vat_rate": "Normal Vat",
                                        "label_quantity": 0,
                                        "auto_calculation_on": "Average Cost",
                                        "markup_cost_to_use": "Average Cost",
                                        "reporting_item": "",
                                        "reporting_factor": 0,
                                        "modules_onhold": [],
                                        "web_item": false,
                                        "regular_supplier": "SKUMA",
                                        "mdr_supplier_id": "",
                                        "suppliers": [],
                                        "supplier_item_code": "",
                                        "style": "",
                                        "colour_number": 0,
                                        "size_number": 0,
                                        "new_prices": [
                                            0,
                                            0,
                                            0,
                                            0,
                                            0,
                                            0,
                                            0,
                                            0,
                                            0,
                                            0
                                        ],
                                        "work_in_progress_quantity": 0,
                                        "extended_description": "",
                                        "notes": "",
                                        "picture": "",
                                        "picture_name": "",
                                        "created": "2022-07-31 00:00:00",
                                        "modified": "2022-09-08 00:00:00",
                                        "cashier": 1,
                                        "boxes": 0,
                                        "maximum_discount": 0,
                                        "is_section7_exempt": false,
                                        "disallow_decimals": false,
                                        "unit_of_measure": "Units",
                                        "line_colour_type": 0,
                                        "is_scale_item": false,
                                        "status": "",
                                        "ordering_method": "Normal",
                                        "order_formula_number": -1,
                                        "override_grv_labels": false,
                                        "override_grv_label_quantity": 0,
                                        "abc_classification": "",
                                        "abc_classification_gp_percentage": 0,
                                        "onhand": 0,
                                        "onhand_available": 0,
                                        "discount_in_modules": [
                                            "Credit Notes",
                                            "Goods Receiving",
                                            "Invoices and/or Recurring Charges",
                                            "Job Cards",
                                            "Point of Sale",
                                            "Purchase Orders",
                                            "Quotes",
                                            "Returns",
                                            "Sales Orders"
                                        ],
                                        "shelf_life": 0,
                                        "last_stock_take": "1899-12-30",
                                        "document_source": 0,
                                        "enable_associated_items": 0,
                                        "exclude_grv_extra": false,
                                        "exclude_selling_value": 0,
                                        "is_batch_control": false,
                                        "default_line_sales_representative": 0
                                    }
                                ]
                            }
                        }
                    }
                ]
            }
        }
    ]
}


=============
Send Submit_Document_Sales_Order in postman with 200 response please


