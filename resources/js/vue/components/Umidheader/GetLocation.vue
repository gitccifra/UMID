<template>
    <el-dialog :visible.sync="dialogVisible"  width="45%" top = "20px" @close="closeModal"> 
         <h5 slot="title"><i class="el-icon-info"></i> Target Location Branch (Philippines)</h5>
          
          <div v-loading="loading" class="row">
              <el-form class="demo-ruleForm" label-width="110px" @submit.native.prevent>
                  <el-form-item label="Region">
                        <el-select v-model="formplace.region" @change="regionChanged('region', formplace.region)"  filterable placeholder="Select">
                            <el-option
                            v-for="item in regionList"
                            :key="item.REGION_CODE"
                            :label="item.REGION_NAME"
                            :value="item.REGION_CODE">
                            <span style="float: left">{{ item.REGION_NAME }}</span>
                            <span style="float: right; color: #8492a6; font-size: 13px">{{ item.PSGC_CODE }}</span>
                            </el-option>
                        </el-select>
                  </el-form-item>

                  <el-form-item label="Province">
                        <el-select v-model="formplace.province" @change="regionChanged('province', formplace.province)"  filterable placeholder="Select">
                                <el-option
                                v-for="item in provinceList"
                                :key="item.PROV_CODE"
                                :label="item.PROVINCE_NAME"
                                :value="item.PROV_CODE">
                                <span style="float: left">{{ item.PROVINCE_NAME }}</span>
                                <span style="float: right; color: #8492a6; font-size: 13px">{{ item.PSGCODE_PROVINCE }}</span>
                                </el-option>
                         </el-select>
                  </el-form-item>


                  <el-form-item label="Mun./City">
                        <el-select v-model="formplace.city" @change="regionChanged('city', formplace.city)" filterable placeholder="Select">
                                <el-option
                                v-for="item in cityList"
                                :key="item.CITY_MUN_CODE"
                                :label="item.CITY_MUN_DESC"
                                :value="item.CITY_MUN_CODE">
                                <span style="float: left">{{ item.CITY_MUN_DESC }}</span>
                                <span style="float: right; color: #8492a6; font-size: 13px">{{ item.PSGCODE_MUNCITY }}</span>
                                </el-option>
                         </el-select>
                  </el-form-item>


                  <el-form-item label="Barangay">
                        <el-select v-model="formplace.barangay" filterable placeholder="Select">
                                <el-option
                                v-for="item in barangayList"
                                :key="item.BRGY_CODE"
                                :label="item.BRGY_NAME"
                                :value="item.BRGY_CODE">
                                <span style="float: left">{{ item.BRGY_NAME }}</span>
                                <span style="float: right; color: #8492a6; font-size: 13px">{{ item.ID }}</span>
                                </el-option>
                         </el-select>
                  </el-form-item>
                


              </el-form>

             <span slot="footer" class="dialog-footer">
                    <el-button type="success" @click="provideData('withBrgy')" round>Select w/Barangay</el-button>
                    <el-button type="primary" @click="provideData('withNoBrgy')" round>Select w/out Barangay</el-button>
                    <el-button @click="dialogVisible = false">Cancel</el-button>
            </span>

          </div>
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
    import Noty from 'noty'
    import {dialogComponent} from '../../mixins/dialogComponent.js'
    import Swal from 'sweetalert2'



    export default
    {
        props: ['baseUrl'],
        data: function()
        {
            let placeform = {
                region: null,
                province: null,
                city: null,
                barangay: null
            }
            

            return{
                dialogVisible   : true,
                homeUrl: this.baseUrl,
                regionList: null,
                provinceList: null,
                cityList: null,
                barangayList: null,
                loading: true,
                formplace: placeform
            }
        },

        created(){
        
            this.getData()

        },

        computed: {
        },

        methods: 
        {

            regionChanged(location_source, parent_chosen_id)
            {
                let data = new FormData()
                data.set('location_type', location_source)
                data.set('parent_source', parent_chosen_id)
                let vm = this;

                 axios.post(this.homeUrl+'/umidheader/get-other-locations', data).then((result)=>{
                    let res = result.data
                    console.log(res)

                    if(location_source=='region')
                     {
                        vm.provinceList = res.result;
                        vm.formplace.province = null;
                        vm.cityList = null;
                        vm.formplace.city = null;                        
                        vm.barangayList = null;
                        vm.formplace.barangay = null;

                     }
                    
                    else if(location_source=='province')
                    {
                        vm.cityList = res.result;
                        vm.formplace.city = null;                        
                        vm.barangayList = null;
                        vm.formplace.barangay = null;
                    }


                    else if(location_source=='city')
                    {
                        vm.barangayList = res.result;
                       
                        vm.formplace.barangay = null;
                    }

                 }).catch(function(error)
                        {
                            
                        });

            },
                
         provideData(selection)
         {


            let row = {
                barangay: selection=='withBrgy' ? this.formplace.barangay : 0,

                barangaytext: selection=='withBrgy' ? this.barangayList.find(x=>x.BRGY_CODE == this.formplace.barangay).BRGY_NAME : '',
                city: this.formplace.city,
                citytext: this.cityList.find(x=>x.CITY_MUN_CODE == this.formplace.city).CITY_MUN_DESC,
                province: this.formplace.province,
                provincetext: this.provinceList.find(x=>x.PROV_CODE == this.formplace.province).PROVINCE_NAME,
                region: this.formplace.region,
                regiontext: this.regionList.find(x=>x.REGION_CODE == this.formplace.region).REGION_NAME,
            };

          this.$emit('select', row)
          this.dialogVisible = false
         },




          getData()
          {
            let data = new FormData()
            // data.set('forapproval', JSON.stringify(this.myForm))
            let vm = this;
            //GET REGION
            axios.post(this.homeUrl+'/umidheader/get-location-list', data).then((result)=>{
                    let res = result.data;

                    if(typeof res !== 'undefined')
                    {
                
                        vm.regionList = res.regionlist;
                     //   vm.provinceList = res.provincelist;
                      //  vm.cityList = res.citylist;
                      //  vm.barangayList = res.barangaylist;

                        vm.loading = false;
                    }


                    else
                    {
                        this.dialogVisible = false;
                    }


            }
            ).catch(function(error)
            {
                this.dialogVisible = false;
            })

          }

        },

        mixins: [dialogComponent], 
    }


</script>