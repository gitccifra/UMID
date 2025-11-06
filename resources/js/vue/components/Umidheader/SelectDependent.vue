<template>
    <el-dialog :visible.sync="dialogVisible"  width="85%" top = "20px" @close="closeModal"> 
        <h5 slot="title"><i class="el-icon-info"></i> Link Dependents to UMID</h5>

        <el-alert
            title="This search engine will only show top 30 names of your query to optimize speed and power."
            type="info"
            show-icon>
        </el-alert>
        <br/>
        <el-form label-width="0" class="demo-dynamic" @submit.native.prevent>
            <el-row :gutter="5">
             
              <el-col :span="20">
                 <el-input v-model="nameInput" autofocus @keyup.enter.native="getStandardData">
                    <!-- <el-button slot="append" type = "primary" @click="getMember()">Find Member</el-button> -->
                </el-input>
              </el-col>
               <el-col :span="4">
                 <el-button size="mini" type="info" @click="getStandardData()">Find</el-button>
              </el-col>
            </el-row>






            <el-form-item label="">
                
            </el-form-item>
        </el-form>

        <el-table :data="tableData" style="width: 100%" height="400" stripe border v-loading = "isGettingMember">
            <el-table-column label="UMID" width="180">
                    <template slot-scope="scope">
                        <span style="margin-left: 10px">{{ scope.row.umid }}</span>
                    </template>
                </el-table-column>

                <el-table-column label="Fullname">
                    <template slot-scope="scope">
                        <span style="margin-left: 10px">{{ scope.row.fullname }}</span>
                    </template>
                </el-table-column>

                 <el-table-column label="Birthday">
                    <template slot-scope="scope">
                        <span style="margin-left: 10px">{{ scope.row.birthday }}</span>
                    </template>
                </el-table-column>


                <el-table-column label="Action" width="100">
                    <template slot-scope="scope">
                        <el-button size="mini" @click="handleEdit(scope.row)">Select</el-button>
                    </template>
                </el-table-column>
        </el-table>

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
         props: [],
        data: function()
        {
          return  {
              tableData: null,
              dialogVisible: true,
              nameInput: "",
              isGettingMember : false,
          }

        },
        created()
        {
        // this.getStandardData()
        },

        computed: {
             /*   standardList(){            
                        let datalist = this.tableData
                        let filterKey = this.nameInput

                        if (filterKey) {
                            if(datalist){
                                datalist = datalist.filter(function (row) {
                                    return String(row.fullname).toLowerCase().indexOf(filterKey) > -1
                                })
                            }
                        }

                        return datalist
                }   */            
        },

        methods: {

            getStandardData()
            {
                this.isGettingMember = true
                let data = new FormData()
        
		    	data.set('employee', JSON.stringify(this.nameInput))

                axios.post(this.$baseUrl+'/umidheader/get-familylink', data).then((result) => {
                        let res = result.data
                        let type = ""
                        let message = ""
                        this.tableData = res
                        this.isGettingMember = false
                        console.log(res);
                    }).catch(function (error) {
                        console.log(error);
                        this.isGettingMember = false
                        if(error.response.status == 403)
                            location.reload()
                    })

            
            },


             handleEdit(row){
             console.log(row)
             this.$emit('select', row)
             this.dialogVisible = false
            }

        },

         mixins: [dialogComponent], 
    }
</script>
