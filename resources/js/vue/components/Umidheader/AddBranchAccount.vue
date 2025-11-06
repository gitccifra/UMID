<template>
    <el-dialog  :visible.sync="dialogVisible"  width="45%" top = "20px" @close="closeModal">    
        <h5 slot="title"><i class="el-icon-info"></i> Assignieng Membership Account</h5>
        <div class = "row">
           <div class = "col-md-12">
                <el-form :model="branchForm" ref="branchForm" position="top">
                    <el-form-item label="UMID" prop="fk_umid" ref="fk_umid">
                        <el-input :disabled="true" type="text" v-model="branchForm.fk_umid" style="width:300px;"></el-input>
                    </el-form-item>
                    <el-form-item label="Customer ID" prop="customer_id" ref="customer_id">
                        <el-input type="text" v-model="branchForm.customer_id" style="width:300px;"></el-input>
                    </el-form-item>

                    <el-form-item label="Date Entry" prop="date_entry" ref="date_entry">
						  		<el-date-picker v-model="branchForm.date_entry"  type="date" placeholder="Pick a date"> </el-date-picker>
					 </el-form-item>

                     <el-form-item label="Mem. Type" prop="mem_type" ref="mem_type">
                        <el-select v-model="branchForm.mem_type" filterable placeholder="Select">
                            <el-option
                                v-for="(item, index) in membershipType" :key="index" :label="item.Description" :value="item.TypeOfMembeship">
                            </el-option>
                        </el-select>
                    </el-form-item>

                    <el-form-item label="Branchs" prop="branch_code" ref="branch_code">
                        <el-select v-model="branchForm.branch_code" filterable placeholder="Select">
                            <el-option
                                v-for="(item, index) in branchcode" :key="index" :label="item.branchname" :value="item.branchcodes">
                            </el-option>
                        </el-select>
                    </el-form-item>
                     

                </el-form>
           </div>
        </div>

         <div class="box-footer">
                    <el-button type="primary" @click="addBranch()" round>Submit</el-button>
                    <el-button @click="dialogVisible = false" round>Cancel</el-button>
        </div>

    </el-dialog>
</template>


<style lang="scss">
  	@import '../../assets/member.scss';
  	@import '~noty/src/noty.scss';
</style>


<script>
    window.noty = require('noty');
    import axios from 'axios'
    import Noty from 'noty'
    import {dialogComponent} from '../../mixins/dialogComponent.js'
    import Swal from 'sweetalert2'
    
    

export default {
    props:['baseUrl', 'umid', 'memType'],
    data: function () {
        
        let varcols;
        varcols = 
            {'fk_umid': this.umid,
             'mem_type': null,
             'mem_status': 'ACTIVE',
             'customer_id': null,
             'date_entry': null,
             'status': 'PENDING',
             'branch_code': null
            };

        let branches;
        branches = [
            {branchname: 'MAIN', branchcodes: '001'}, 
            {branchname: 'NABUN', branchcodes: '002'}, 
            {branchname: 'CARMEN', branchcodes: '003'}, 
            {branchname: 'BAJADA', branchcodes: '004'}, 
        ];
        
        return {


            branchForm: varcols,
            dialogVisible   : true,
            membershipType: this.memType,
            branchcode: branches,
            homeUrl: this.baseUrl
          
        }
    },


    methods: {


        clearFields()
        {
            this.branchForm.fk_umid = '';
            this.branchForm.mem_type = '';
            this.branchForm.mem_status = '';
            this.branchForm.customer_id = '';
            this.branchForm.date_entry = '';
            this.branchForm.status = '';
            this.branchForm.branch_code = '';
        },

        addBranch()
        {
            let vm = this

         Swal({
                title: 'New Information Confirmation',
                text: "Are you sure you want to save the member information? This action cannot be undone.",
                type: "warning",
                showCancelButton: true,
                confirmButtonText: 'Proceed',
                
  				confirmButtonClass: 'btn btn-success',
                focusConfirm: false,
                focusCancel: false,
                cancelButtonText: 'Cancel',
  				cancelButtonClass: 'btn',
                reverseButtons: true,
                background: '#fff',
                width: '400px',
                padding: 0
            }).then((willProceed)=>{
                if(willProceed.value)
                {
                    let data = new FormData()

                  // console.log(this.branchForm);
                    data.set('branchdata', JSON.stringify(this.branchForm));

                    axios.post(this.homeUrl+'/umidactivebranch/create-temp-branch', data).then((result)=>{
                        let res = result.data;

                        if(res.status == 'okay')
                        {
                            this.clearFields();

                            new Noty({
                                              theme: 'mint',
                                              type: 'success' ,
                                              layout: 'topRight',
                                              text: 'Branch Request Saved. Kindly wait for Approval.',
                                              timeout: 2500,
                                              callbacks:{
                                               
                                                  onClose: (() => {
                                                    console.log(window.location.href=this.baseUrl+'/umidheader/view?id='+this.umid);
                                                        })
                                              }
                                          }).show();
                        }
   
                        else if(res.status == 'bad')
                        {
                            let detail = res.error.umid_branch;
             //   console.log(res.error);
                            if(Object.keys(detail).length > 0){
				            		Object.keys(detail).forEach(function(key) {
				            			vm.$refs[key].validateMessage = detail[key][0]
				            			vm.$refs[key].validateState = "error"
									});
				            	}

                        }

                        else if(res.status=='errorbad')
                         {
                           console.log(res.errorc);
                         }


                         else
                         {
                             console.log(res);
                         }

                    }).catch(function(error){

                        console.log(error.message);
                    });



                }


            })


        }

    },

      mixins: [dialogComponent],    

}
</script>

