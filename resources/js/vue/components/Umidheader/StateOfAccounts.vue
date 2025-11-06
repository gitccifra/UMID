<template>
     <el-dialog :visible.sync="dialogVisible"  width="85%" top = "20px" @close="closeModal"> 
       <h5 slot="title"><i class="el-icon-info"></i> Branch Statement of Accounts</h5>
        


            <!-- /.box-header -->
     
                <div v-loading = "isGettingMember">
                        <el-table
                  :data="tableData.savings"
                 
                  style="width: 100%">
                  <el-table-column
                    prop="scproductname"
                    label="Savings Product Availed"
                    width="180">
                  </el-table-column>
                   <el-table-column
                    prop="accountnumber"
                    label="AccountNumber"
                    width="180">
                  </el-table-column>
                   <el-table-column
                    label="Balance"
                   >
                    <template slot-scope="scope">
                        {{scope.row.balance | numeral('0,0.00')}}
                    </template> 
                  </el-table-column>
                   <el-table-column
                    prop="openedby"
                    label="Opened By"
                   >
                  </el-table-column>
                  <el-table-column
                    prop="openingdate"
                    label="Date opened"
                   >
                  </el-table-column>
                 
                </el-table>

                <hr/>

               
               <el-table
                  :data="tableData.loans"
                 
                  style="width: 100%">
                  <el-table-column
                    prop="loanproductname"
                    label="Loan Product Availed"
                    width="180">
                  </el-table-column>
                   <el-table-column
                    prop="accountnumber"
                    label="AccountNumber"
                    width="180">
                  </el-table-column>


                  <el-table-column
                    label="Principal"
                   >
                    <template slot-scope="scope">
                        {{scope.row.principal | numeral('0,0.00')}}
                    </template> 
                  </el-table-column>
                   

                   <el-table-column
                    label="Prin. Bal."
                   >
                    <template slot-scope="scope">
                        {{scope.row.principalbalance | numeral('0,0.00')}}
                    </template> 
                  </el-table-column>
                  
                   <el-table-column
                    prop="disburseddate"
                    label="Disbursed Date"
                   >
                    </el-table-column>
                    <el-table-column
                    prop="numberofterm"
                    label="Term"
                   >
                  </el-table-column>


                  <el-table-column
                    prop="maturitydate"
                    label="Mat. Date"
                   >
                  </el-table-column>

                  <el-table-column
                    prop="del_age"
                    label="Delq. Age"
                   >
                  </el-table-column>
                 
                </el-table>
            </div>

            <!-- /.box-body -->









     </el-dialog>
</template>


<style lang="scss">
    @import '../../assets/member.scss';
    @import '../../assets/site.scss';
  	@import '~noty/src/noty.scss';
</style>


<script>
    import axios from 'axios'
    import {dialogComponent} from '../../mixins/dialogComponent.js'

export default {
    props: ['baseUrl', 'branch', 'customerid'],
    data: function()
        {
          return  {
              tableData: {
                  savings: null,
                  loans:null
              },
              dialogVisible: true,
              isGettingMember : true,
          }

        },

     created()
        {
        this.getStandardData()
        },

    methods:{

         getStandardData()
            {
                 let data = new FormData()
                 let vm = this;
                 let passdata = {customer: this.customerid, branch: this.branch};
                data.set('typedata', JSON.stringify(passdata))

                axios.post(this.$baseUrl+'/umidheader/get-branch-statement-account', data).then((result) => {
                        let res = result.data
                        let type = ""
                        let message = ""
                        this.tableData = res
                        this.isGettingMember = false
                       // console.log(this.tableData);
                    }).catch(function (error) {
                        console.log('harold');
                        vm.isGettingMember = false
                        if(error.response.status == 403)
                            location.reload()
                    })

            
            },

    },

    mixins: [dialogComponent], 
}
</script>
