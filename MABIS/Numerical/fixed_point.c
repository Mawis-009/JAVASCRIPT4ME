#include <stdio.h>
#include <conio.h>
#include <stdlib.h>
#include <math.h>

#define g(u) (pow((3.0 * u + 5.0), 1.0 / 3.0))
#define E 0.001

int main() 
{
    float u0, u1;

lbl1:
    printf("Enter the initial guess:\n");
    scanf("%f", &u0);

lbl2:
    u1 = g(u0);
    
    if (fabs(g(u1) - u1) <= E) 
    {
        printf("The root is: %f\n", u1);
        exit(0);
    }
    
    if (fabs((u1 - u0) / u1) <= E) 
    {
        printf("The root is: %f\n", u1);
        exit(0);
    } 
    else 
    {
        u0 = u1;
        goto lbl2;
    }

    return 0;
}

