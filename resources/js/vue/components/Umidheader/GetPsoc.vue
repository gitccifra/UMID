<template>
     <el-dialog :visible.sync="dialogVisible"  width="85%" top = "20px" @close="closeModal"> 
        <h5 slot="title"><i class="el-icon-info"></i> {{info}} Data Search</h5>
        <el-form label-width="0" class="demo-dynamic" @submit.native.prevent>
            <el-form-item label="">
                <el-input v-model="nameInput" autofocus>
                    <!-- <el-button slot="append" type = "primary" @click="getMember()">Find Member</el-button> -->
                </el-input>
            </el-form-item>
        </el-form>
        <el-table :data="standardList" style="width: 100%" height="400" stripe border v-loading = "isGettingMember">
                <el-table-column label="Code" width="180">
                    <template slot-scope="scope">
                        <span style="margin-left: 10px">{{ scope.row.Code }}</span>
                    </template>
                </el-table-column>

                <el-table-column label="Description">
                    <template slot-scope="scope">
                        <span style="margin-left: 10px">{{ scope.row.Description }}</span>
                    </template>
                </el-table-column>

                 <el-table-column label="1st Level">
                    <template slot-scope="scope">
                        <span style="margin-left: 10px">{{ scope.row.FirstLevel }}</span>
                    </template>
                </el-table-column>

                 <el-table-column label="2nd Level">
                    <template slot-scope="scope">
                        <span style="margin-left: 10px">{{ scope.row.SecondLevel }}</span>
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
window.noty = require('noty');
    import axios from 'axios'
    import {dialogComponent} from '../../mixins/dialogComponent.js'


export default {
     props: ['infoType'],
     data: function()
        {
          return  {
              tableData: null,
              dialogVisible: true,
              info: this.infoType,
              nameInput: "",
              isGettingMember : true,
          }

        },



        created()
        {
          //  console.log("created " + this.info)
        this.getStandardData()
        },



        computed: {
            standardList(){            
            let datalist = this.tableData
            let filterKey = this.nameInput

            if (filterKey) {
                if(datalist){
                    datalist = datalist.filter(function (row) {
                        return String(row.Description).toLowerCase().indexOf(filterKey) > -1
                    })
                }
            }

            return datalist
        }

        },

        methods: {

            getStandardData()
            {
                 let data = new FormData()
                data.set('typedata', this.info)

                axios.post(this.$baseUrl+'/umidheader/get-phil-standard', data).then((result) => {
                        let res = result.data
                        let type = ""
                        let message = ""
                        this.tableData = res
                        this.isGettingMember = false
                        console.log(this.tableData);
                    }).catch(function (error) {
                        console.log(error);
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
