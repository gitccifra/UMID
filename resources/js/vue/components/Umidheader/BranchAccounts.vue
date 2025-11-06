<template>


    <div>

      <el-tabs type="card">
          <el-tab-pane label="Profile">
                
        <el-collapse>
          <el-collapse-item title="Personals" name="1">
          
          
                  <el-card class="box-card" style="margin-bottom:10px;">

                   
                                  <strong class="text-muted"><i class="fa fa-book margin-r-5"></i> Basic Info</strong>

                                                              <table id="w0" class="table table-striped table-bordered detail-view"><tbody>
                                                                    
                                                                    <tr><th>Firstname</th><td>{{modelHead.firstname}}</td></tr>
                                                                    <tr><th>Middlename</th><td>{{modelHead.middlename}}</td></tr>
                                                                    <tr><th>Lastname</th><td>{{modelHead.lastname}}</td></tr>
                                                                    <tr><th>Ext. Name</th><td>{{modelHead.extensionname}}</td></tr>
                                                                    <tr><th>Birth Cert.</th><td>{{modelHead.birthcertificate}}</td></tr>
                                                                    <tr><th>Gender</th><td>{{modelHead.gender}}</td></tr>
                                                                    <tr><th>Nationality</th><td>{{modelHead.nationality}}</td></tr>
                                                                    <tr><th>Country</th><td>{{modelHead.country}}</td></tr>
                                                                    <tr><th>Civil Status</th><td>{{modelHead.civilstatus}}</td></tr>
                                                                    <tr><th>Date of Birth</th><td>{{modelHead.birthday}}</td></tr>
                                                                    <tr><th>Religious Views</th><td>{{modelHead.religion}}</td></tr>
                                                                  </tbody>
                                                              </table>

                            Addresses
                                                              <table class="table table-hover table-bordered">
                            <tbody><tr>
                              <th>Address Type</th>
                              <th>Unit</th>
                              <th>Bldg.</th>
                              <th>Lot</th>
                              <th>House No.</th>
                              <th>Purok</th>
                              <th>Subdv.</th>
                              <th>Brgy.</th>
                              <th>Mun./City</th>
                              <th>Province</th>
                            </tr>
                            <tr>
                              <td><span class="label label-success" style="font-size:15px;">Birthplace</span></td>
                              <td>-</td>
                              <td>-</td>
                              <td>-</td>
                              <td>-</td>
                              <td>-</td>
                              <td>-</td>
                              <td>{{modelHead.birthbarangaylabel}}</td>
                              <td>{{modelHead.birthcitylabel}}</td>
                              <td>{{modelHead.birthprovincelabel}}</td>
                            </tr>
                            <tr>
                              <td><span class="label label-info" style="font-size:15px;">Permanent Address</span></td>
                              <td>{{modelHead.roomNo}}</td>
                              <td>{{modelHead.bldgName}}</td>
                              <td>{{modelHead.phase}}</td>
                              <td>{{modelHead.houseNo}}</td>
                              <td>{{modelHead.Purok}}</td>
                              <td>{{modelHead.subdivision}}</td>
                              <td>{{modelHead.permbarangaylabel}}</td>
                              <td>{{modelHead.permcitylabel}}</td>
                              <td>{{modelHead.permprovincelabel}}</td>
                            </tr>
                            <tr>
                              <td><span class="label label-warning " style="font-size:15px;">Presents Address</span></td>
                              <td>{{modelHead.p_roomNo}}</td>
                              <td>{{modelHead.p_bldgname}}</td>
                              <td>{{modelHead.p_phase}}</td>
                              <td>{{modelHead.p_houseNo}}</td>
                              <td>{{modelHead.p_Purok}}</td>
                              <td>{{modelHead.p_subdivision}}</td>
                              <td>{{modelHead.presbarangaylabel}}</td>
                              <td>{{modelHead.prescitylabel}}</td>
                              <td>{{modelHead.presprovincelabel}}</td>
                            </tr>
                            
                          </tbody></table>


                  </el-card>


                          <el-card  class="box-card" style="margin-bottom:10px;">
                                                  <strong class="text-muted"><i class="fa fa-book margin-r-5"></i> Mother's Maiden Name</strong>
                                                  <table id="w0" class="table table-striped table-bordered detail-view"><tbody>
                                                        <tr><th>Firstname</th><td>{{modelHead.motherfirstname}}</td></tr>
                                                        <tr><th>Middlename</th><td>{{modelHead.mothermiddlename}}</td></tr>
                                                        <tr><th>Lastname</th><td>{{modelHead.motherlastname}}</td></tr>
                  
                                                      </tbody>
                                                  </table>
                          </el-card>

                          <el-card  class="box-card" style="margin-bottom:10px;">
                                                  <strong class="text-muted"><i class="fa fa-book margin-r-5"></i> Contacts</strong>
                                                  <table id="w0" class="table table-striped table-bordered detail-view"><tbody>
                                                        <tr><th>Mobile No.</th><td>{{modelHead.mobileNumber}}</td></tr>
                                                        <tr><th>Home No.</th><td>{{modelHead.homeNumber}}</td></tr>
                                                        <tr><th>Office No.</th><td>{{modelHead.officeNumber}}</td></tr>
                                                        <tr><th>Email Address</th><td>{{modelHead.email}}</td></tr>
                                                        <tr><th>Abroad (Mobile)</th><td>{{modelHead.mobileAbroad}}</td></tr>
                                                        <tr><th>Abroad (Home)</th><td>{{modelHead.homeAbroad}}</td></tr>
                                                        <tr><th>Business (Direct)</th><td>{{modelHead.businessDirect}}</td></tr>
                                                        <tr><th>Business (Trunk)</th><td>{{modelHead.businessTrunk}}</td></tr>
                                                      </tbody>
                                                  </table>
                          </el-card>


                          <el-card  class="box-card">
                                                  <strong class="text-muted"><i class="fa fa-book margin-r-5"></i> Employment</strong>
                                                  <table id="w0" class="table table-striped table-bordered detail-view"><tbody>
                                                        <tr><th>Employer</th><td>{{modelHead.employer}}</td></tr>
                                                        <tr><th>Salary Type</th><td>{{modelHead.salaryType}}</td></tr>
                                                        <tr><th>Position</th><td>{{modelHead.position}}</td></tr>
                                                        <tr><th>Other Position</th><td>{{modelHead.otherPosition}}</td></tr>
                                                        <tr><th>Date Hired</th><td>{{modelHead.dateHired | formatsDate}}</td></tr>
                                                        <tr><th>Regularization Date</th><td>{{modelHead.regularization | formatsDate }}</td></tr>
                                                        <tr><th>Employer Address</th><td>{{modelHead.addressEmployer}}</td></tr>
                                                        <tr><th>Employer Contact No.</th><td>{{modelHead.contactNoEmployer}}</td></tr>
                                                        <tr><th>PSOC</th><td>{{modelHead.psoclabel}}</td></tr>
                                                        <tr><th>PSIC</th><td>{{modelHead.psiclabel}}</td></tr>
                                                      </tbody>
                                                  </table>

                                                  For OFW
                                                  <table id="w0" class="table table-striped table-bordered detail-view"><tbody>
                                                        <tr><th>Land-Based</th><td>{{modelHead.landBased}}</td></tr>
                                                        <tr><th>Sea-Based</th><td>{{modelHead.seaBased}}</td></tr>
                                                        
                                                      </tbody>
                                                  </table>


                                                  Business
                                                  <table id="w0" class="table table-striped table-bordered detail-view"><tbody>
                                                        <tr><th>Name</th><td>{{modelHead.businessName}}</td></tr>
                                                        <tr><th>Date Started</th><td>{{modelHead.businessDateStart}}</td></tr>
                                                        <tr><th>Address</th><td>{{modelHead.businessAddress}}</td></tr>
                                                        <tr><th>Type</th><td>{{modelHead.businessType}}</td></tr>
                                                        <tr><th>Contact No.</th><td>{{modelHead.BusinessContactNo}}</td></tr>
                                                        <tr><th>Income Bracket</th><td>{{modelHead.incomeBracket}}</td></tr>
                                                        <tr><th>Occupation</th><td>{{modelHead.occupationStatus}}</td></tr>
                                                        <tr><th>Income Source</th><td>{{modelHead.sourceIncome}}</td></tr>
                                                      </tbody>
                                                  </table>
                          </el-card>

                      

        
                
       
                       
                                       
          </el-collapse-item>
          <el-collapse-item title="Familty Affiliates" name="2">
              <template>
                <el-table
                  :data="modelDependents"
                  style="width: 100%">
                  <el-table-column
                    prop="Relationship"
                    label="Relationship"
                    width="180">
                  </el-table-column>
                  <el-table-column
                    prop="DepFirstName"
                    label="Firstname"
                    >
                  </el-table-column>
                  <el-table-column
                    prop="DepMiddleName"
                    label="Middlename">
                  </el-table-column>
                   <el-table-column
                    prop="DepLastName"
                    label="Lastname"
                    >
                  </el-table-column>
                  <el-table-column
                    prop="Gender"
                    label="Gender">
                  </el-table-column>
                   <el-table-column
                    prop="IsBeneficiary"
                    label="Beneficiary?"
                   >
                  </el-table-column>
                  <el-table-column
                    prop="IsDependent"
                    label="Dependent?">
                  </el-table-column>
                   <el-table-column
                    prop="civilstatus"
                    label="Civil Status"
                   >
                  </el-table-column>
                  <el-table-column
                    prop="depUMID"
                    label="UMID">
                  </el-table-column>
                   <el-table-column
                    prop="ContactDetails"
                    label="Contact No."
                    >
                  </el-table-column>
                  <el-table-column
                    prop="isdeceased"
                    label="Deceased?">
                  </el-table-column>
                </el-table>
              </template>
          </el-collapse-item>
          <el-collapse-item title="Identifications(ID's)" name="3">
            <template>
                <el-table
                  :data="modelIdentification"
                  style="width: 100%">
                  <el-table-column
                    prop="IdentificationTypeID"
                    label="ID Type"
                    width="180">
                  </el-table-column>
                  <el-table-column
                    prop="IDNumber"
                    label="ID No."
                    >
                  </el-table-column>
                  <el-table-column
                    prop="DateIssued"
                    label="Date Issued">
                  </el-table-column>
                   <el-table-column
                    prop="DateExpiry"
                    label="Date Expiry"
                    >
                  </el-table-column>
                  <el-table-column
                    prop="IsLifeTime"
                    label="is Lifetime?">
                  </el-table-column>
                   <el-table-column
                    prop="IsUsed"
                    label="is Used?"
                   >
                  </el-table-column>
                </el-table>
              </template>
          </el-collapse-item>
          <el-collapse-item title="Vehicles" name="4">
            <template>
                <el-table
                  :data="modelVehicle"
                 
                  style="width: 100%">
                  <el-table-column
                    prop="VEHICLE_TYPE"
                    label="Vehicle Type"
                    width="180">
                  </el-table-column>
                  <el-table-column
                    prop="PLATE_NUMBER"
                    label="Plate Number"
                    >
                  </el-table-column>
                  <el-table-column
                    prop="IS_ACTIVE"
                    label="Is Used?">
                  </el-table-column>
                </el-table>
              </template>
          </el-collapse-item>
        </el-collapse>
     

          </el-tab-pane>
          <el-tab-pane label="Timeline">
            <!--start -->
            <div class="row">
        <div class="col-md-12">
          <!-- The time line -->
          <ul class="timeline" v-for="trail in updateTrails " :key="trail.value">
            <!-- timeline time label -->
          
            <li class="time-label">
                  <span class="bg-green">
                    {{ trail.dateApproved | formatsDate}}
                  </span>
            </li>
            <!-- /.timeline-label -->
            <!-- timeline item -->
            <li>
              <i class="fa fa-envelope bg-blue"></i>

              <div class="timeline-item">
                <span class="time"><i class="fa fa-clock-o"></i> {{trail.date_created}}</span>

                <h3 class="timeline-header"><a href="#">{{trail.created_by}}</a> updated {{trail.mode}}</h3>

                <div class="timeline-body">
                  
                </div>
                <div class="timeline-footer">
                  <a class="btn btn-primary btn-xs">Read more</a>
                  <a class="btn btn-danger btn-xs">Delete</a>
                </div>
              </div>
            </li>
        



          
          

          </ul>
        </div>
        <!-- /.col -->
      </div>
            <!--end of start -->
          </el-tab-pane>

      </el-tabs>

      



        



    

        <div class="box box-info">
            <div class="box-header with-border">
              <h5 class="box-title text-light-blue">Branch Membership Accounts</h5>
            </div>

            <div class="box-body">
 <el-button type="success"  @click="showModal2 = true">Add Branch Membership Account</el-button>

        <el-table
            :data="branchData"
            style="width: 100%">
                  <el-table-column type="expand">
                    <template slot-scope="props">
                      <p>Customer ID: {{ props.row.customer_id }}</p>
                      <p>Date Entry: {{ props.row.date_entry }}</p>
                      <p>Mem. Status: {{ props.row.mem_status }}</p>
                      <p>Status: {{ props.row.status }}</p>
                    </template>
                  </el-table-column>
                  <el-table-column
                    label="Branch"
                    prop="branch_code">
                  </el-table-column>
                  <el-table-column
                    label="Mem. Type"
                    prop="description">
                            <template slot-scope="scope">
                              <el-tag
                                :type="scope.row.mem_status.includes('Close')  ? 'danger' : 'success'"
                                disable-transitions>{{scope.row.description}}</el-tag>
                            </template>
                  </el-table-column>

                  <el-table-column
                    fixed="right"
                    label="Operations"
                    width="120">
                    <template slot-scope="scope">
                        
                      <el-button :disabled="scope.row.branch_code == $activeBranch && scope.row.mem_status=='ACTIVE'  ? false : true" type="text" @click="vartwo.branch_code=scope.row.branch_code; vartwo.fk_branchaccount_id = scope.row.id; showModal = true" size="small">Edit</el-button>
                      
                      
                      
                      <el-button type="text" size="small" @click="hitMeView(scope.row)">Details</el-button>
                    </template>
                  </el-table-column>



        </el-table>           
            </div>
        </div>


    <update-status :base-url="baseUrl" :deact-status="varone" :tran-form="vartwo" v-if = "showModal"  @close = "showModal = false" >

    </update-status>

    <add-branch-account :base-url="baseUrl" :umid="varumid" :mem-type="membershiptype" v-if = "showModal2"  @close = "showModal2 = false" >

    </add-branch-account>

    <state-of-accounts :base-url="baseUrl" :branch="branch" :customerid="customerid" v-if = "showModalStatement"  @close = "showModalStatement = false" >

    </state-of-accounts>
 
     
    </div>
</template>

<style lang="scss">
  	@import '../../assets/member.scss';
    @import '~noty/src/noty.scss';
    @import "~noty/src/themes/mint.scss";


</style>

<style>

</style>



<script>
    import axios from 'axios'
    import Noty from 'noty'
    import Multiselect from 'vue-multiselect'
    import DataTable from 'vue-materialize-datatable'
    import Swal from 'sweetalert2'
    



    export default {
        props: ['baseUrl', 'branchData', 'deactivationStatus', 'branchTransaction', 'umid', 'memType',
        'modelHead', 'modelVehicle', 'modelIdentification', 'modelDependents', 'updateTrails'
        ],
        
        
        data: function(){
            
            return {
                branchInfo: this.branchData,
                showModal:false,  
                showModal2: false,
                branch: '',
                customerid: '',
                homeUrl: this.baseUrl,
                showModalStatement: false,
                varone: this.deactivationStatus,
                vartwo: this.branchTransaction,
                varumid: this.umid,
                membershiptype: this.memType,
                tabPosition: 'top',
                message: ''
            }
        },


        filters: {
          formatsDate: function(value)
          {
            return moment(String(value)).format('MMM Do YYYY')
          }

        },


        methods: {

          hitMeView(data)
          {
            console.log(data)
            this.branch = data.branch_code;
            this.customerid = data.customer_id;
            this.showModalStatement = true;

          }


        }



       


    }
</script>


